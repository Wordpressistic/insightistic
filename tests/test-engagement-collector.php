<?php
/**
 * Server-side privacy tests for the public engagement collector.
 *
 * All HTTP is captured by the shared stub; no request reaches GA4.
 *
 * @package Insightistic
 */

// PHPCS:ignoreFile -- standalone test, WordPress is not loaded.

require_once __DIR__ . '/wp-stubs.php';
require_once __DIR__ . '/lib.php';

function wp_unslash( $value ) {
	return $value;
}
function sanitize_key( $value ) {
	return preg_replace( '/[^a-z0-9_\-]/', '', strtolower( (string) $value ) );
}
function sanitize_text_field( $value ) {
	return trim( strip_tags( (string) $value ) );
}
function wp_parse_url( $url, $component = -1 ) {
	return parse_url( $url, $component );
}
function esc_url_raw( $url ) {
	return (string) $url;
}
function home_url( $path = '' ) {
	return 'https://store.example.test/shop' . $path;
}
function is_user_logged_in() {
	return false;
}
function wp_rand( $min, $max ) {
	return $min;
}
function wp_get_consent_type() {
	return $GLOBALS['insightistic_test_consent_type'] ?? false;
}
function wp_has_consent( $category ) {
	return 'statistics' === $category && ! empty( $GLOBALS['insightistic_test_statistics_consent'] );
}
function add_query_arg( $args, $url ) {
	return $url . '?' . http_build_query( $args );
}

require_once dirname( __DIR__ ) . '/includes/class-insightistic-encryption.php';
require_once dirname( __DIR__ ) . '/includes/class-insightistic-engagement.php';

$GLOBALS['insightistic_test_options']['insightistic_engagement_enabled'] = 1;
$GLOBALS['insightistic_test_options']['insightistic_measurement_id']    = 'G-SYNTHETIC';
$GLOBALS['insightistic_test_options']['insightistic_measurement_secret'] = Insightistic_Encryption::encrypt( 'synthetic-secret' );
$GLOBALS['insightistic_test_consent_type'] = 'optin';
$GLOBALS['insightistic_test_statistics_consent'] = true;
$_SERVER['HTTP_ORIGIN']  = 'https://store.example.test';
$_SERVER['REMOTE_ADDR']  = '192.0.2.10';
$_SERVER['REQUEST_METHOD'] = 'POST';

function send_collector_fixture( $event, array $params ) {
	$GLOBALS['insightistic_test_http_calls'] = array();
	$_POST = array(
		'event'     => $event,
		'client_id' => '1234567890.123456',
		'params'    => wp_json_encode( $params ),
	);
	try {
		( new Insightistic_Engagement() )->handle_track();
	} catch ( RuntimeException $e ) {
		if ( ! in_array( $e->getMessage(), array( 'wp_send_json_success', 'wp_send_json_error: consent_required' ), true ) ) {
			throw $e;
		}
	}
	$calls = $GLOBALS['insightistic_test_http_calls'];
	return isset( $calls[0]['args']['body'] ) ? json_decode( $calls[0]['args']['body'], true ) : array();
}

// The server must reject missing, denied, or withdrawn consent even when an
// old cached page still submits to the collector.
$GLOBALS['insightistic_test_statistics_consent'] = false;
$without_consent = send_collector_fixture( 'content_copy', array( 'copy_length' => 12 ) );
assert_same( array(), $without_consent, 'collector drops events when opt-in consent is absent' );
$GLOBALS['insightistic_test_statistics_consent'] = true;
$allowed_event = send_collector_fixture( 'content_copy', array( 'copy_length' => 12 ) );
assert_same( 12, $allowed_event['events'][0]['params']['copy_length'] ?? null, 'collector forwards only after explicit opt-in consent' );
$GLOBALS['insightistic_test_statistics_consent'] = false;
$withdrawn_event = send_collector_fixture( 'content_copy', array( 'copy_length' => 12 ) );
assert_same( array(), $withdrawn_event, 'collector drops stale cached-page events after withdrawal' );
$GLOBALS['insightistic_test_statistics_consent'] = true;
$GLOBALS['insightistic_test_consent_type'] = 'optout';
$optout_event = send_collector_fixture( 'content_copy', array( 'copy_length' => 12 ) );
assert_same( array(), $optout_event, 'collector requires opt-in consent mode' );
$GLOBALS['insightistic_test_consent_type'] = false;
$GLOBALS['insightistic_test_statistics_consent'] = true;
$missing_integration = send_collector_fixture( 'content_copy', array( 'copy_length' => 12 ) );
assert_same( array(), $missing_integration, 'collector remains default-deny when consent mode is not configured' );
$GLOBALS['insightistic_test_consent_type'] = 'optin';

$forged = send_collector_fixture(
	'content_copy',
	array(
		'page_location' => 'https://store.example.test/private?email=person@example.test#secret',
		'copy_length'   => 24,
		'email'         => 'person@example.test',
		'link_text'     => 'private page text',
		'custom_data'   => 'arbitrary value',
	)
);
$forwarded = $forged['events'][0]['params'] ?? array();
assert_same( array( 'copy_length', 'page_location' ), array_keys( $forwarded ), 'collector forwards only allowlisted copy parameters and server-derived location' );
assert_same( 24, $forwarded['copy_length'] ?? null, 'collector preserves a valid copy length' );
assert_same( 'https://store.example.test', $forwarded['page_location'] ?? null, 'collector replaces forged location with origin only' );
assert_true( false === strpos( wp_json_encode( $forwarded ), 'person@example.test' ), 'collector excludes forged personal values' );
assert_true( false === strpos( wp_json_encode( $forwarded ), '/private' ), 'collector excludes a forged path, query and fragment' );

$outbound = send_collector_fixture(
	'outbound_link_click',
	array(
		'link_domain'   => array( 'malformed' ),
		'page_location' => 'https://attacker.example/path?email=person@example.test',
		'email'         => 'person@example.test',
		'link_url'      => 'https://external.example.com/private?token=secret',
	)
);
$params = $outbound['events'][0]['params'] ?? array();
assert_same( array( 'page_location' ), array_keys( $params ), 'outbound event drops malformed non-scalar hostnames' );
assert_same( 'https://store.example.test', $params['page_location'] ?? null, 'outbound event location is server-derived' );
assert_true( false === strpos( wp_json_encode( $params ), 'person@example.test' ), 'outbound event excludes attacker-supplied personal values' );

$outbound = send_collector_fixture(
	'outbound_link_click',
	array(
		'link_domain' => 'external.example.com',
	)
);
assert_same( 'external.example.com', $outbound['events'][0]['params']['link_domain'] ?? null, 'outbound event preserves a valid hostname' );

$search = send_collector_fixture(
	'site_search',
	array(
		'search_term'   => 'private search query',
		'page_location' => 'https://store.example.test/search?s=private',
		'email'         => 'person@example.test',
	)
);
assert_same( array( 'page_location' ), array_keys( $search['events'][0]['params'] ?? array() ), 'site search event drops every caller-supplied value' );

$bad_scroll = send_collector_fixture(
	'scroll_depth',
	array(
		'percent_scrolled' => 37,
		'page_location'    => 'https://store.example.test/path',
	)
);
assert_same( array( 'page_location' ), array_keys( $bad_scroll['events'][0]['params'] ?? array() ), 'scroll event drops invalid milestones' );

echo "\nengagement collector privacy: ";
test_summary( 'engagement-collector' );
