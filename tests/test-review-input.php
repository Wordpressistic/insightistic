<?php
/** WordPress.org review regressions. */
require_once __DIR__ . '/wp-stubs.php';
require_once __DIR__ . '/lib.php';
require_once dirname( __DIR__ ) . '/includes/class-insightistic-ai.php';
require_once dirname( __DIR__ ) . '/includes/class-insightistic-system-status.php';

function sanitize_text_field( $value ) {
	return trim( strip_tags( $value ) );
}

function is_email( $value ) {
	return filter_var( $value, FILTER_VALIDATE_EMAIL );
}

function sanitize_email( $value ) {
	return filter_var( $value, FILTER_SANITIZE_EMAIL );
}

foreach ( array( array(), '{', 'false', '[]', '123', '{"__proto__":1}' ) as $raw ) {
	assert_same( array(), Insightistic_AI::sanitize_analytics_json( $raw ), 'invalid analytics input rejected' );
}
assert_same(
	array( 'overview' => array( 'totalUsers' => 15, 'name' => 'Test' ) ),
	Insightistic_AI::sanitize_analytics_json( '{"overview":{"totalUsers":15,"<key>":3,"name":"<b>Test</b>"}}' ),
	'nested keys and text sanitized without changing metric names'
);
foreach ( array( array(), '{', 'false', '{"settings":{"insightistic_addons!":[]}}' ) as $raw ) {
	assert_true( is_wp_error( Insightistic_System_Status::import_json( $raw ) ), 'invalid import rejected' );
}
$input = '{"settings":{"insightistic_addons":{"<script>":1,"woocommerce_pro":1,"content_lab":[1]},"insightistic_email_automations":{"enabled":1,"recipients":"qa@example.org,broken","time":"99:99","frequency":["daily"],"day":"friday","unknown":{"x":1}},"insightistic_ai_consent":"false","insightistic_api_private_key":"ignored"}}';
assert_true( Insightistic_System_Status::import_json( $input ), 'valid fields imported' );
assert_same( array( 'content_lab' => 0, 'woocommerce_pro' => 1 ), get_option( 'insightistic_addons' ), 'only known boolean add-ons' );
assert_same( array( 'enabled' => 1, 'frequency' => 'weekly', 'day' => 'friday', 'time' => '09:00', 'recipients' => 'qa@example.org' ), get_option( 'insightistic_email_automations' ), 'typed email settings only' );
assert_same( 0, get_option( 'insightistic_ai_consent' ), 'false string cannot enable consent' );
assert_same( false, get_option( 'insightistic_api_private_key' ), 'secret option excluded' );

Insightistic_System_Status::import_json( '{"settings":{"insightistic_ai_consent":1,"insightistic_indexnow_direct":1}}' );
assert_same( 0, get_option( 'insightistic_ai_consent' ), 'imports cannot grant AI consent' );
assert_same( false, get_option( 'insightistic_indexnow_direct' ), 'imports cannot opt into IndexNow' );
test_summary( 'review-input' );
