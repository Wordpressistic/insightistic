<?php
/**
 * Real WooCommerce refund/currency regression gate. Run only on the disposable
 * fixture at 127.0.0.1:8498. Optional INSIGHTISTIC_FIXTURE_HPOS=1 uses HPOS.
 */
$_SERVER['HTTP_HOST'] = '127.0.0.1:8498';
require '/var/www/html/wp-load.php';
if ( 'http://127.0.0.1:8498' !== home_url() || '4.8.0' !== INSIGHTISTIC_VERSION ) {
	throw new RuntimeException( 'Expected the isolated fixture and the exact 4.8.0 package.' );
}
add_filter( 'pre_wp_mail', '__return_true' );
$phase = getenv( 'INSIGHTISTIC_FIXTURE_HPOS' ) ? 'HPOS' : 'legacy';
if ( 'HPOS' === $phase ) {
	update_option( 'woocommerce_custom_orders_table_enabled', 'yes' );
}
if ( \Automattic\WooCommerce\Utilities\OrderUtil::custom_orders_table_usage_is_enabled() !== ( 'HPOS' === $phase ) ) {
	throw new RuntimeException( 'Unexpected WooCommerce storage mode' );
}
$assert = static function ( $condition, $label ) use ( $phase ) {
	if ( ! $condition ) {
		throw new RuntimeException( "{$phase} FAIL: {$label}" );
	}
	echo "{$phase} PASS: {$label}\n";
};
$assert( 'G-QAFIXTURE01' === get_option( 'insightistic_ga_measurement_id' ), '4.7.4 setting survived upgrade' );
$today = current_datetime()->setTime( 0, 0 );
$product = new WC_Product_Simple();
$product->set_name( 'QA Product ' . $phase );
$product->set_regular_price( '100' );
$product->set_status( 'publish' );
$product->save();
$sale = static function ( $currency, $total, $date, $with_item = true ) use ( $product ) {
	$order = new WC_Order();
	$order->set_currency( $currency );
	$order->set_date_created( $date->getTimestamp() );
	$order->set_date_paid( $date->getTimestamp() + 8 );
	$order->set_status( 'completed' );
	if ( $with_item ) {
		$order->add_product( $product, 1, array( 'total' => $total, 'subtotal' => $total ) );
	}
	$order->set_total( $total );
	$order->save();
	return $order;
};
$refund = static function ( $order, $amount ) {
	$refund = wc_create_refund( array( 'order_id' => $order->get_id(), 'amount' => $amount, 'refund_payment' => false ) );
	if ( is_wp_error( $refund ) ) {
		throw new RuntimeException( $refund->get_error_message() );
	}
	return $refund;
};
$usd = $sale( 'USD', 100, $today->modify( '-1 day +4 hours' ) );
$eur = $sale( 'EUR', 70, $today->modify( '-1 day +5 hours' ) );
$gbp = $sale( 'GBP', 40, $today->modify( '-30 days' ) );
$full = $refund( $usd, 100 );
$partial = $refund( $eur, 20 );
$old = $refund( $gbp, 10 );
$assert( 'refunded' === wc_get_order( $usd->get_id() )->get_status(), 'Woo changes fully refunded parent status' );
$commerce = new Insightistic_Woocommerce();
update_option( 'insightistic_addons', array( 'woocommerce_pro' => 1 ) );
$report = $commerce->get_dashboard_data( 7, true, 'USD' );
$euro = $commerce->get_dashboard_data( 7, true, 'EUR' );
$pound = $commerce->get_dashboard_data( 7, true, 'GBP' );
foreach ( array( array( $report, 'USD', 100, 100, 0 ), array( $euro, 'EUR', 70, 20, 50 ), array( $pound, 'GBP', 0, 10, -10 ) ) as list( $data, $code, $gross, $refunded, $net ) ) {
	$assert( $data['period']['currency'] === $code && (float) $gross === $data['overview']['revenue']['value'] && (float) $refunded === $data['refunds']['amount'] && (float) $net === $data['overview']['net_revenue']['value'], "{$code} gross, refund, net match real fixture" );
	$assert( $data['structured_data']['currency'] === $code && (float) $gross === $data['structured_data']['gross_revenue'] && (float) $refunded === $data['structured_data']['refund_amount'] && (float) $net === $data['structured_data']['net_revenue'], "{$code} AI payload matches dashboard" );
	$assert( (float) $gross === (float) array_sum( $data['timeline']['revenue'] ) && 7 === count( $data['timeline']['labels'] ), "{$code} chart matches totals and seven local dates" );
}
$assert( array() === array_diff( array( 'USD', 'EUR', 'GBP' ), $report['currencies'] ), 'three independent options available' );
$assert( 'EUR' === $commerce->get_dashboard_data( 7, false, 'EUR' )['period']['currency'], 'cached report stays scoped to currency' );
$before = $sale( 'CAD', 8, $today->modify( '-6 days -1 second' ) );
$on = $sale( 'CAD', 9, $today->modify( '-6 days' ) );
$cad = $commerce->get_dashboard_data( 7, true, 'CAD' );
$assert( 9.0 === $cad['structured_data']['gross_revenue'] && 8.0 === $cad['structured_data']['previous']['gross_revenue'], 'local midnight splits consecutive comparison windows' );

if ( ! getenv( 'INSIGHTISTIC_FIXTURE_KEEP_UI' ) ) {
	foreach ( array( $full, $partial, $old, $usd, $eur, $gbp, $before, $on, $product ) as $object ) {
		$object->delete( true );
	}
}

