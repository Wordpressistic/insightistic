<?php
/**
 * Run only inside the disposable Woo reconciliation fixture, with HTTP mocked
 * before transport. Real Woo creates the paged order and separate refund row.
 */
$_SERVER['HTTP_HOST'] = '127.0.0.1:8498';
require '/var/www/html/wp-load.php';
if ( 'http://127.0.0.1:8498' !== home_url() || '4.8.0' !== INSIGHTISTIC_VERSION ) {
	throw new RuntimeException( 'Expected only the 4.8.0 fixture.' );
}
add_filter( 'pre_wp_mail', '__return_true' );
update_option( 'insightistic_connector_key_id', 'qa-connector-480' );
update_option( 'insightistic_connector_secret', Insightistic_Encryption::encrypt( 'qa-fixture-signing-secret' ) );
update_option( 'insightistic_sync_settings', array( 'sync_site_health' => 0, 'sync_orders' => 1, 'sync_products' => 0, 'sync_customers' => 0 ) );

$old_stamp = '2000-01-01 00:00:00';
update_option( 'insightistic_last_sync', $old_stamp );
$fixture_rest = array();
$yesterday = current_datetime()->setTime( 2, 3, 4 )->modify( '-1 day' );
for ( $i = 0; $i < 51; ++$i ) {
	$order = new WC_Order();
	$order->set_currency( 'JPY' );
	$order->set_status( 'completed' );
	$order->set_total( '100' );
	$order->set_date_created( $yesterday->getTimestamp() );
	$order->set_date_paid( $yesterday->getTimestamp() + 9 );
	$order->save();
	$fixture_rest[] = $order;
}
$last = end( $fixture_rest );
$refund = wc_create_refund( array( 'order_id' => $last->get_id(), 'amount' => 20, 'refund_payment' => false ) );
if ( is_wp_error( $refund ) ) {
	throw new RuntimeException( $refund->get_error_message() );
}

$fail_page_two = true;
$completions   = 0;
$pages         = array();
$imported      = array();
add_filter(
	'pre_http_request',
	static function ( $pre, $args, $url ) use ( &$fail_page_two, &$completions, &$pages, &$imported ) {
		$path = wp_parse_url( $url, PHP_URL_PATH );
		$code = 200;
		if ( '/api/connector/v1/orders/bulk' === $path ) {
			$rows  = json_decode( $args['body'], true )['orders'];
			$pages[] = count( $rows );
			if ( $fail_page_two && 2 === count( $pages ) ) {
				$code = 503;
			} else {
				foreach ( $rows as $row ) {
					$imported[ $row['external_order_id'] ] = $row;
				}
			}
		} elseif ( '/api/connector/v1/sync-complete' === $path ) {
			++$completions;
		} else {
			return new WP_Error( 'unexpected_fixture_request', 'Unexpected outbound request stopped.' );
		}
		return array( 'response' => array( 'code' => $code ), 'body' => '{}' );
	},
	10,
	3
);
$check = static function ( $ok, $label ) {
	if ( ! $ok ) {
		throw new RuntimeException( $label );
	}
	echo "PASS: {$label}\n";
};
$sync = new Insightistic_Sync();
$sync->sync_orders( 1 );
// Invoke the second scheduled job explicitly so the test does not need WP-Cron.
$sync->sync_orders( 2 );
$check( array( 50, 6 ) === $pages, 'real Woo paginates 56 orders and excludes all refund posts' );
$check( 0 === $completions && $old_stamp === Insightistic_Sync::last_sync(), 'page 2 failure sends no completion and preserves freshness' );

$pages = array();
$fail_page_two = false;
$sync->sync_orders( 1 );
$sync->sync_orders( 2 );
$check( array( 50, 6 ) === $pages && 1 === $completions && 56 === count( $imported ), 'retry produces 56 distinct source IDs and completes once' );
$check( $old_stamp !== Insightistic_Sync::last_sync(), 'successful retry updates freshness' );
$check( ! isset( $imported[ $refund->get_id() ] ), 'refund object is not sent as an order' );
$row = $imported[ $last->get_id() ];
$check( 'JPY' === $row['currency'] && 100.0 === (float) $row['total'] && 20.0 === (float) $row['refund_total'], 'parent payload retains amount, JPY and refund total' );
$check( strtotime( $row['created_at_store'] ) === $yesterday->getTimestamp() && strtotime( $row['paid_at_store'] ) === $yesterday->getTimestamp() + 9, 'exact created and paid instants preserved' );
$refund->delete( true );
foreach ( $fixture_rest as $order ) {
	$order->delete( true );
}

