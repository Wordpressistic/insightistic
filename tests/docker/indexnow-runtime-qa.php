<?php
/**
 * Real WordPress runtime checks for IndexNow authorization and visibility.
 * All HTTP is intercepted; no IndexNow request leaves this disposable site.
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( 1 );
}

$assert = static function ( $condition, $message ) {
	if ( ! $condition ) {
		throw new RuntimeException( 'FAIL: ' . $message );
	}
	echo 'PASS: ' . $message . "\n";
};

if ( ! class_exists( 'Insightistic_IndexNow' ) || ! class_exists( 'Insightistic_Saas_Client' ) ) {
	throw new RuntimeException( 'Insightistic IndexNow runtime is not loaded.' );
}

delete_option( 'insightistic_indexnow_queue' );

$requests = array();
add_filter(
	'pre_http_request',
	static function ( $pre, $args, $url ) use ( &$requests ) {
		$requests[] = array( 'url' => $url, 'args' => $args );
		if ( false !== strpos( $url, 'api.insightistic.com/api/connector/v1/indexnow/' ) ) {
			return array(
				'headers'  => array(),
				'body'     => wp_json_encode( array( 'submitted' => 1, 'accepted' => 1, 'failed' => 0, 'skipped_duplicate' => 0, 'skipped_invalid_host' => 0 ) ),
				'response' => array( 'code' => 200, 'message' => 'Synthetic QA' ),
				'cookies'  => array(),
			);
		}
		if ( 'https://api.indexnow.org/indexnow' === $url ) {
			return array(
				'headers'  => array(),
				'body'     => '',
				'response' => array( 'code' => 202, 'message' => 'Synthetic QA' ),
				'cookies'  => array(),
			);
		}
		return new WP_Error( 'qa_http_blocked', 'Outbound HTTP blocked by IndexNow QA fixture.' );
	},
	PHP_INT_MAX,
	3
);

$set_state = static function ( $opt_in, $visible, $paired ) {
	update_option( 'insightistic_indexnow_direct', $opt_in ? 1 : 0, false );
	update_option( 'blog_public', $visible ? '1' : '0', false );
	update_option(
		'insightistic_indexnow',
		array(
			'key'                => 'abcdef0123456789abcdef0123456789',
			'key_location'       => home_url( '/abcdef0123456789abcdef0123456789.txt' ),
			'key_file_confirmed' => true,
			'key_source'         => 'synthetic-qa',
			'auto_submit_enabled'=> 'yes',
		),
		false
	);
	if ( $paired ) {
		update_option( 'insightistic_connector_key_id', 'synthetic-qa-key', false );
		update_option( 'insightistic_connector_secret', Insightistic_Encryption::encrypt( 'synthetic-qa-secret' ), false );
	} else {
		delete_option( 'insightistic_connector_key_id' );
		delete_option( 'insightistic_connector_secret' );
	}
};

$plugin = new Insightistic_IndexNow();
$set_state( false, true, true );
$assert( ! Insightistic_IndexNow::is_enabled(), 'paired site stays disabled until the feature-specific setting is enabled' );

$post_id = wp_insert_post(
	array(
		'post_title'  => 'Synthetic IndexNow QA',
		'post_status' => 'publish',
		'post_type'   => 'post',
		'post_name'   => 'synthetic-indexnow-qa',
	)
);
if ( is_wp_error( $post_id ) ) {
	throw new RuntimeException( $post_id->get_error_message() );
}

$before = count( $requests );
$plugin->maybe_submit_post( $post_id, get_post( $post_id ), true );
$assert( count( $requests ) === $before && empty( Insightistic_IndexNow::queue() ), 'paired opt-out sends no request and queues no URL' );

$set_state( true, true, true );
Insightistic_IndexNow::queue_add( 'https://qa.example.test/queued-before-discourage' );
$set_state( true, false, true );
$assert( empty( Insightistic_IndexNow::queue() ), 'turning on Discourage immediately clears a previously queued URL' );
$before = count( $requests );
$hidden_post_id = wp_insert_post(
	array(
		'post_title'  => 'Synthetic Hidden IndexNow QA',
		'post_status' => 'publish',
		'post_type'   => 'post',
		'post_name'   => 'synthetic-hidden-indexnow-qa',
	)
);
if ( is_wp_error( $hidden_post_id ) ) {
	throw new RuntimeException( $hidden_post_id->get_error_message() );
}
$assert( count( $requests ) === $before && empty( Insightistic_IndexNow::queue() ), 'Discourage blocks a freshly published URL on the paired route' );
Insightistic_IndexNow::queue_add( 'https://qa.example.test/queued-while-discourage-active' );
$plugin->flush_queue();
$assert( count( $requests ) === $before && empty( Insightistic_IndexNow::queue() ), 'Discourage blocks flush and discards URLs queued while visibility is restricted' );

$set_state( true, true, true );
Insightistic_IndexNow::queue_add( 'https://qa.example.test/paired-authorized' );
$plugin->flush_queue();
$assert( count( $requests ) === $before + 1, 'explicitly authorized paired route makes one intercepted request' );
$assert( false !== strpos( $requests[ $before ]['url'], 'api.insightistic.com/api/connector/v1/indexnow/submit' ), 'paired destination is api.insightistic.com connector submit' );

$set_state( true, true, true );
Insightistic_IndexNow::queue_add( 'https://qa.example.test/queued-before-toggle-off' );
$set_state( false, true, true );
$assert( empty( Insightistic_IndexNow::queue() ), 'turning the explicit IndexNow switch off immediately clears a previous queue' );

$before = count( $requests );
$set_state( true, true, false );
Insightistic_IndexNow::queue_add( 'https://qa.example.test/direct-authorized' );
$plugin->flush_queue();
$assert( count( $requests ) === $before + 1, 'explicitly authorized direct route makes one intercepted request' );
$assert( 'https://api.indexnow.org/indexnow' === $requests[ $before ]['url'], 'direct destination is api.indexnow.org/indexnow' );

echo "INDEXNOW WORDPRESS RUNTIME QA: PASS\n";
