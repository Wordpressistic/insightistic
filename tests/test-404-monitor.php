<?php
/**
 * Standalone regression for the 404 monitor with optional mbstring absent.
 *
 * @package Insightistic
 */
// PHPCS:ignoreFile -- standalone test, WordPress is not loaded.
require_once __DIR__ . '/wp-stubs.php';
require_once __DIR__ . '/lib.php';

function is_404() { return $GLOBALS['fixture_404']; }
function is_admin() { return false; }
function wp_doing_ajax() { return false; }
function wp_unslash( $value ) { return $value; }
function sanitize_text_field( $value ) { return trim( strip_tags( (string) $value ) ); }
function wp_parse_url( $url, $component = -1 ) { return parse_url( $url, $component ); }
function esc_url_raw( $url ) { return (string) $url; }
function home_url() { return 'https://example.test'; }

require_once dirname( __DIR__ ) . '/includes/class-insightistic-engagement.php';

$monitor = new Insightistic_Engagement();
$GLOBALS['fixture_404'] = false;
$_SERVER['REQUEST_URI'] = '/not-a-404';
$monitor->maybe_log_404();
assert_same( array(), get_option( 'insightistic_404_log', array() ), 'normal pages are not logged' );
$GLOBALS['fixture_404'] = true;
$_SERVER['REQUEST_URI'] = '/missing?private=one';
$_SERVER['HTTP_REFERER'] = 'https://external.example/page?query=secret';
$monitor->maybe_log_404();
$_SERVER['REQUEST_URI'] = '/missing?private=two';
$monitor->maybe_log_404();
$entry = get_option( 'insightistic_404_log' )[ md5( '/missing' ) ];
assert_same( '/missing', $entry['path'], '404 path excludes query string' );
assert_same( 2, $entry['count'], 'query variants are grouped' );
assert_same( array( 'external.example' => true ), $entry['referrers'], 'only referrer host is stored' );
$_SERVER['REQUEST_URI'] = '/' . str_repeat( 'a', 400 );
$monitor->maybe_log_404();
$ascii = '/' . str_repeat( 'a', 299 );
assert_same( $ascii, get_option( 'insightistic_404_log' )[ md5( $ascii ) ]['path'], 'ASCII path capped at 300 characters' );
$_SERVER['REQUEST_URI'] = '/' . str_repeat( '雪', 400 );
$monitor->maybe_log_404();
$unicode = '/' . str_repeat( '雪', 299 );
assert_same( $unicode, get_option( 'insightistic_404_log' )[ md5( $unicode ) ]['path'], 'UTF-8 path capped without splitting characters' );
assert_true( false !== wp_json_encode( get_option( 'insightistic_404_log' ) ), 'log remains valid JSON' );
assert_same( array(), $GLOBALS['insightistic_test_http_calls'], '404 monitor makes no outbound calls' );
test_summary( '404 monitor' );
