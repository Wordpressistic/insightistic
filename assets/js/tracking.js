/**
 * Insightistic - Frontend Engagement Tracking
 * Posts custom events to the Insightistic server-side collector, which then
 * forwards them to the GA4 Measurement Protocol. The Measurement Protocol
 * secret stays on the server and is never exposed to the browser.
 * < 3KB minified (budget enforced by `npm run size`). Loaded only when enabled in Settings.
 *
 * @package Insightistic
 */
( function () {
	'use strict';

	if ( typeof insightisticTracking === 'undefined' ) {
		return;
	}

	var cfg    = insightisticTracking;
	var origin = window.location.hostname;
	var consentGranted = false;

	function hasOptInConsent() {
		var type = window.wp_consent_type || window.wp_fallback_consent_type || ( window.consent_api && window.consent_api.consent_type );
		return typeof window.wp_has_consent === 'function' && typeof type === 'string' && type.toLowerCase().indexOf( 'optin' ) !== -1 && type.toLowerCase().indexOf( 'optout' ) === -1 && window.wp_has_consent( 'statistics' ) === true;
	}

	consentGranted = hasOptInConsent();
	if ( document.addEventListener ) {
		document.addEventListener( 'wp_consent_type_defined', function () {
			consentGranted = hasOptInConsent();
		} );
		document.addEventListener( 'wp_listen_for_consent_change', function ( event ) {
			if ( event && event.detail && Object.prototype.hasOwnProperty.call( event.detail, 'statistics' ) ) {
				consentGranted = event.detail.statistics === 'allow' && hasOptInConsent();
			}
		} );
	}
/* ------------------------------------------------------------------ */
	/* Server-side collector helper                                        */
	/* ------------------------------------------------------------------ */
	function sendEvent( name, params ) {
		// Recheck on every event so withdrawal stops sends immediately. Events
		// observed before consent are discarded and never queued for later.
		consentGranted = consentGranted && hasOptInConsent();
		if ( ! consentGranted ) {
			return;
		}
		var body = new URLSearchParams(
			{
				action   : cfg.action,
				nonce    : cfg.nonce,
				event    : name,
				client_id: getClientId(),
				params   : JSON.stringify( Object.assign( { page_location: window.location.origin }, params || {} ) )
			}
		);

		if ( navigator.sendBeacon ) {
			navigator.sendBeacon( cfg.endpoint, body );
		} else if ( window.fetch ) {
			fetch( cfg.endpoint, { method: 'POST', body: body, keepalive: true } );
		}
	}

	var pageClientId = ( Math.floor( Math.random() * 9e9 ) + 1e9 ) + '.' + Math.floor( Date.now() / 1000 );

	function getClientId() {
		return pageClientId;
	}

	/* ------------------------------------------------------------------ */
	/* Outbound Link Tracking                                              */
	/* ------------------------------------------------------------------ */
	if ( cfg.trackOutbound ) {
		document.addEventListener(
			'click',
			function ( e ) {
				var link = e.target.closest( 'a' );
				if ( ! link ) {
					return;
				}
				var href = link.href || '';
				if ( href && link.hostname && link.hostname !== origin && ! href.startsWith( 'javascript' ) ) {
					sendEvent(
						'outbound_link_click',
						{
							link_domain: link.hostname
						}
					);
				}
			}
		);
	}

	/* ------------------------------------------------------------------ */
	/* File Download Tracking                                              */
	/* ------------------------------------------------------------------ */
	if ( cfg.trackDownloads ) {
		var downloadExts = /\.(pdf|zip|docx?|xlsx?|pptx?|mp3|mp4|csv|rar|7z|tar|gz|dmg|exe|pkg)(\?|#|$)/i;
		document.addEventListener(
			'click',
			function ( e ) {
				var link = e.target.closest( 'a' );
				if ( ! link ) {
					return;
				}
				var href = link.href || '';
				if ( downloadExts.test( href ) ) {
					var ext = href.match( downloadExts );
					sendEvent(
						'file_download',
						{
							file_ext  : ext ? ext[1].toLowerCase() : ''
						}
					);
				}
			}
		);
	}

	/* ------------------------------------------------------------------ */
	/* Scroll Depth Tracking                                               */
	/* ------------------------------------------------------------------ */
	if ( cfg.trackScroll ) {
		var scrollFired      = {};
		var scrollMilestones = [ 25, 50, 75, 100 ];

		function onScroll() {
			var scrollTop = window.pageYOffset || document.documentElement.scrollTop;
			var docHeight = document.documentElement.scrollHeight - document.documentElement.clientHeight;
			var pct       = docHeight > 0 ? Math.round( ( scrollTop / docHeight ) * 100 ) : 0;

			for ( var i = 0; i < scrollMilestones.length; i++ ) {
				var milestone = scrollMilestones[ i ];
				if ( pct >= milestone && ! scrollFired[ milestone ] ) {
					scrollFired[ milestone ] = true;
					sendEvent(
						'scroll_depth',
						{
							percent_scrolled: milestone,
						}
					);
				}
			}
		}

		var scrollTimer;
		window.addEventListener(
			'scroll',
			function () {
				clearTimeout( scrollTimer );
				scrollTimer = setTimeout( onScroll, 200 );
			},
			{ passive: true }
		);
	}

	/* ------------------------------------------------------------------ */
	/* Form Submit + Site Search Tracking                                  */
	/* ------------------------------------------------------------------ */
	document.addEventListener(
		'submit',
		function ( e ) {
			var f = e.target;
			if ( ! f || f.tagName !== 'FORM' ) {
				return;
			}
			var q = f.querySelector( 'input[name="s"],input[type="search"]' );
			if ( q && q.value ) {
				sendEvent(
					'site_search',
					{
					}
				);
				return;
			}
			sendEvent(
				'form_submit',
				{
				}
			);
		},
		true
	);

	/* ------------------------------------------------------------------ */
	/* Video Play Tracking (first play per video)                          */
	/* ------------------------------------------------------------------ */
	var playedVideos = {};
	document.addEventListener(
		'play',
		function ( e ) {
			var v = e.target;
			if ( ! v || v.tagName !== 'VIDEO' ) {
				return;
			}
			var src = v.currentSrc || v.src || '';
			if ( playedVideos[ src ] ) {
				return;
			}
			playedVideos[ src ] = 1;
			sendEvent(
				'video_play',
				{
				}
			);
		},
		true
	);

	/* ------------------------------------------------------------------ */
	/* Content Copy Tracking (once per page view)                          */
	/* ------------------------------------------------------------------ */
	var copyFired = false;
	document.addEventListener(
		'copy',
		function () {
			if ( copyFired ) {
				return;
			}
			copyFired = true;
			var sel   = String( ( window.getSelection && window.getSelection() ) || '' );
			sendEvent(
				'content_copy',
				{
					copy_length: sel.length
				}
			);
		}
	);

	/* ------------------------------------------------------------------ */
	/* Element Click Tracking (.isp-track)                                */
	/* ------------------------------------------------------------------ */
	if ( cfg.trackEvents && cfg.eventSelectors && cfg.eventSelectors.length ) {
		document.addEventListener(
			'click',
			function ( e ) {
				for ( var i = 0; i < cfg.eventSelectors.length; i++ ) {
					var el = e.target.closest( cfg.eventSelectors[ i ] );
					if ( el ) {
						sendEvent(
							'element_click',
							{
							}
						);
						break;
					}
				}
			}
		);
	}

} )();
