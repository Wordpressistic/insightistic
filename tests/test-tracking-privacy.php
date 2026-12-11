<?php
/**
 * Static regression checks for the optional engagement tracker privacy boundary.
 *
 * These checks never execute browser tracking or send network requests.
 *
 * @package Insightistic
 */

$source = file_get_contents( dirname( __DIR__ ) . '/assets/js/tracking.js' );
if ( false === $source ) {
	fwrite( STDERR, "FAIL: could not read tracking.js\n" );
	exit( 1 );
}

$forbidden = array(
	'document.cookie',
	'readCookie',
	'window.location.href',
	'link_url',
	'link_text',
	'file_url',
	'file_name',
	'search_term',
	'form_action',
	'video_url',
	'element_text',
	'element_class',
);
foreach ( $forbidden as $value ) {
	if ( false !== strpos( $source, $value ) ) {
		fwrite( STDERR, "FAIL: tracker contains disallowed value: {$value}\n" );
		exit( 1 );
	}
}
if ( false === strpos( $source, 'window.location.origin' ) ) {
	fwrite( STDERR, "FAIL: tracker must limit page location to the site origin\n" );
	exit( 1 );
}
if ( false === strpos( $source, 'var pageClientId =' ) || false === strpos( $source, 'return pageClientId;' ) ) {
	fwrite( STDERR, "FAIL: tracker must use only its page-scoped in-memory client ID\n" );
	exit( 1 );
}
foreach ( array( "wp_has_consent( 'statistics' )", 'wp_consent_type_defined', 'wp_listen_for_consent_change', 'event.detail.statistics === \'allow\'', 'if ( ! consentGranted )' ) as $required ) {
	if ( false === strpos( $source, $required ) ) {
		fwrite( STDERR, "FAIL: tracker is missing consent gate: {$required}\n" );
		exit( 1 );
	}
}

echo "PASS: engagement tracker requires live opt-in, stops on withdrawal, is cookieless, and excludes raw URL and field values\n";
