=== Insightistic ===
Contributors: developershuvo
Tags: analytics, search console, pagespeed, ga4, woocommerce
Requires at least: 5.6
Tested up to: 7.2
Requires PHP: 8.0
Stable tag: 4.8.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

View GA4, Search Console, PageSpeed, Cloudflare, WooCommerce, and AI growth insights inside your WordPress dashboard. No account required.

== Description ==

Insightistic brings GA4, Google Search Console, PageSpeed, Cloudflare, WooCommerce and engagement insights into WordPress. No account is required for core analytics. A free Insightistic account is optional for Cloud AI and dashboard sync.

Not affiliated with or endorsed by Google or Cloudflare.

= Analytics and performance =

* GA4 reports: sessions, users, revenue, transactions, channels, countries, pages and trends.
* Search Console: clicks, impressions, CTR, position, queries, pages and devices.
* PageSpeed: mobile and desktop scores, Core Web Vitals and URL tests.
* Cloudflare: edge traffic, cache, countries and firewall summaries through an account connection or your own read-only token.
* WooCommerce: revenue, orders and product insights.

= Reports and tools =

* Optional email digests use your site's WordPress mail (`wp_mail`).
* Free tools include SEO opportunities, anomaly alerts, content performance, WooCommerce insights and a server-side 404 monitor.
* Optional AI analysis is off until an administrator opts in and requests it. It uses Insightistic Cloud AI; the plugin does not call AI providers directly.
* Engagement tracking is optional and requires a consent manager integrated with the WP Consent API and configured for opt-in. The API itself does not display a consent prompt. The tracker sends no event unless a visitor explicitly allows the Statistics category, and stops immediately after denial or withdrawal. Without that integration, tracking stays off. Events use no Insightistic cookies or browser storage, send only the site origin for page location, and omit raw URLs, search terms, form values, text, file names and media URLs.

= Security and compatibility =

Credentials are encrypted before storage. By default, the site-specific key is in the same database as ciphertext; define `INSIGHTISTIC_ENCRYPTION_KEY` outside the database for key separation. Existing encrypted credentials and legacy migration are supported. The plugin uses capability checks, nonces, sanitized inputs and escaped output.

== Installation ==


1. Upload the plugin folder to `/wp-content/plugins/`
2. Activate the plugin through the **Plugins** menu in WordPress
3. Go to **Insightistic  Settings** and open the **GA4** tab
4. Paste your Google Service Account JSON key (or use the "Import from JSON" button)
5. Enter your GA4 Property ID (numeric, e.g. 123456789)
6. Click **Save Settings**, then open the dashboard

**GA4 Service Account setup:**

1. Go to [Google Cloud Console](https://console.cloud.google.com/)  IAM & Admin  Service Accounts
2. Create a new service account and download its JSON key file
3. In the plugin Settings  GA4 tab, click **Import from JSON** and paste the key file contents
4. In your GA4 property, go to Admin  Property Access Management and add the service account email with the **Viewer** role
5. Enter your GA4 Property ID and click Save

**Search Console (optional):**
Use the same service account email  add it as a Full User in Google Search Console  Settings  Users and permissions.

**PageSpeed (optional):**
Create an API key in Google Cloud Console with the PageSpeed Insights API enabled and enter it in Settings  PageSpeed.

== Frequently Asked Questions ==

= Does this slow down my site? =

No. All data is fetched in the WordPress admin via AJAX. The optional engagement tracking script is under 2 KB and is only loaded when you enable it.

= Why use a service account instead of OAuth? =

Service account tokens never expire and require no browser callback. OAuth tokens typically expire every 7 days and need periodic re-authorisation, which can silently break dashboards on shared or managed hosting.

= Are my API keys stored securely? =

Credentials are encrypted before storage. By default, a site-specific key is stored in the same WordPress database as the encrypted values, so this does not protect against database-only access. For key separation, define INSIGHTISTIC_ENCRYPTION_KEY in configuration outside the database. Existing encrypted credentials and legacy decryption migration are supported.

= Does this plugin require an Insightistic account? =

No. GA4, Search Console, PageSpeed, Cloudflare (with your own token), WooCommerce Intelligence, SEO, anomaly alerts, content lab, engagement tracking, and email digests all work with no account. An account is optional and is only used for Insightistic Cloud AI and for syncing this site to the Insightistic dashboard.

= Is Insightistic affiliated with Google? =

No. "GA4", "Google Analytics", and "Search Console" are used only to describe the services you connect with your own credentials.

= Does the AI analysis run automatically? =

No. AI analysis is off by default, needs your explicit consent in Settings > AI Insights, and then only runs when you click "Get AI Insights".

= Which AI service does the plugin use? =

Only Insightistic Cloud AI (api.insightistic.com). The plugin does not store any AI provider key and does not call any AI provider directly; the Insightistic service chooses the model on its side. Printing loaded reports and saving PDFs are local and free. Each new cloud analysis uses AI credits from your Insightistic account; free accounts get a limited monthly allowance.

= Do I need an Insightistic account? =

No. GA4, Search Console, PageSpeed, Cloudflare, WooCommerce Intelligence, SEO, anomaly alerts, Content Lab, engagement tracking, IndexNow pings, the 404 monitor and email digests all work without an account. A free account is only needed if you choose to use the optional Insightistic Cloud AI service.

= Is any feature locked or paid? =

No. Everything in this plugin is free and unlocked. There are no paid add-ons inside the plugin.

= What does the engagement tracking script collect? =

When enabled by an administrator, the tracker requires a consent manager integrated with the WP Consent API and configured for opt-in, plus an explicit visitor allowance of the Statistics category. The WP Consent API is an integration layer and does not display a consent prompt itself. The browser checks consent before every event, discards events observed before consent, and stops after denial or withdrawal. The server checks the current consent cookie again before forwarding each event, including requests from cached pages. If the API is absent, consent mode is not opt-in, or consent is missing, events are not sent. The tracker sends event types and limited values such as scroll percentage, outbound hostname, file extension, copy length, and this site's origin. It does not read or write Insightistic cookies or browser storage; its random client ID exists only in memory for the current page load. It sends only the site origin as page location, never a path, query string or fragment, and omits raw search terms, form values, visible text, file names and media URLs. Disabling the administrator setting stops future events. Manage events already received in GA4 there.

= Is GA4 the only analytics platform supported? =

Yes. Insightistic is purpose-built for GA4. Universal Analytics was shut down by Google in July 2023.

= What date range does Search Console cover? =

Search Console data has a 23 day processing delay and covers up to 16 months of history. The plugin requests the last 90 days by default.

= Will this work on multisite? =

The plugin can be network-activated but each site requires its own credentials configured separately via its own Insightistic Settings page.

== Screenshots ==

1. Overview dashboard  8 stat cards, timeline chart, traffic source donut, top countries, pages, and channels
2. Search Console tab  clicks, impressions, CTR, average position, top queries, top pages, and device breakdown
3. PageSpeed tab  animated score rings for mobile and desktop, plus Core Web Vitals grid with pass/fail badges
4. AI Insights panel  overall score, key findings, and prioritised recommendations
5. Settings page  tabbed interface covering GA4, Search Console, PageSpeed, Engagement, AI, and Docs
6. Addons page  five free modules: Email, SEO, Anomaly, Content Lab, and WooCommerce Intelligence

= How are stored credentials encrypted? =

Insightistic encrypts configured credentials before storing them. If you define INSIGHTISTIC_ENCRYPTION_KEY in wp-config.php, that external value is used. Otherwise the plugin generates a random key and stores it in this site's WordPress database, separate from the encrypted option. When using the default key, a database-only export contains both the key and ciphertext, so administrators who need stronger separation should configure INSIGHTISTIC_ENCRYPTION_KEY outside the database. Current ciphertext does not depend on WordPress authentication salts; legacy ciphertext may still use the auth salt and is re-encrypted on first successful read.

== External services ==

This plugin contacts external services only after you save credentials or explicitly activate an optional account. Nothing is sent on activation.

**Google Analytics Data API and OAuth (when you save a service account)**

* Used for: reading GA4 reports you ask the dashboard to load.
* Data sent: your GA4 property ID and the report request (date range, dimensions, metrics). No visitor list is uploaded by the plugin.
* When: admin dashboard loads and manual refreshes, and when you send an email digest that includes GA4 numbers.
* Services: oauth2.googleapis.com (to mint a token from your service-account key) and analyticsdata.googleapis.com.
* Terms: https://policies.google.com/terms
* Privacy: https://policies.google.com/privacy

**Google Search Console API (optional, same service account)**

* Used for: clicks, impressions, queries, and pages.
* Data sent: your Search Console property URL and the report request.
* When: you open the Search Console tab or refresh it.
* Service: www.googleapis.com (Search Console API, webmasters/v3; token from oauth2.googleapis.com).
* Terms: https://policies.google.com/terms
* Privacy: https://policies.google.com/privacy

**PageSpeed Insights API (optional, your API key)**

* Used for: Lighthouse scores and Core Web Vitals for a URL you choose.
* Data sent: the URL you test, and your API key.
* When: you run a speed test.
* Service: www.googleapis.com (PageSpeed Insights API).
* Terms: https://policies.google.com/terms
* Privacy: https://policies.google.com/privacy

**GA4 Measurement Protocol (optional, only if Engagement tracking is enabled)**

* Used for: forwarding the events you opted into (outbound clicks, scroll depth, downloads, and similar) to your own GA4 property.
* Data sent: event name and non-PII parameters, plus your Measurement ID. The API secret stays on the server.
* When: a front-end event fires and the site posts it to admin-ajax, which forwards it.
* Service: www.google-analytics.com
* Terms: https://policies.google.com/terms
* Privacy: https://policies.google.com/privacy

**Cloudflare API (optional, only if you paste your own API token)**

* Used for: edge traffic, cache, and firewall summaries for your zone.
* Data sent: zone id and the read request. The token stays on this site.
* When: you open Traffic Insights or refresh it.
* Service: api.cloudflare.com
* Terms: https://www.cloudflare.com/terms/
* Privacy: https://www.cloudflare.com/privacypolicy/

**404 & broken-link monitoring (local by default)**

* Used for: identifying broken URLs on this site and showing their hit counts and external referring hosts in the local WordPress dashboard.
* Data stored locally: the request path, first/last-seen timestamps, hit count, and distinct external referrer host names. No IP address or user agent is stored. The rolling log keeps up to 200 paths and can be cleared by an administrator.
* Data sent: nothing is sent while the plugin is unconnected. After you activate an Insightistic account, the daily dashboard sync can send the local 404/broken-link summaries to Insightistic.
* Service: local WordPress storage by default; api.insightistic.com only after account activation and sync.

* Terms: https://www.insightistic.com/terms/
* Privacy: https://www.insightistic.com/privacy-policy/

**Insightistic Cloud AI (optional, off by default, only after you opt in)**

* Used for: generating the AI Insights analysis shown on the dashboard (GA4/Search Console, WooCommerce, and Cloudflare analysis).
* Data sent: the analytics summary already shown on the dashboard for the selected date range (for example sessions, top pages and sources, Search Console queries and clicks, WooCommerce revenue, product and refund totals, or Cloudflare traffic totals), the selected analysis focus, and the instructions for the analysis. The request is signed with this site's Insightistic connection key. No GA4/Google/Cloudflare credentials and no payment data are sent.
* When: only when an administrator has (1) connected a free Insightistic account, (2) enabled AI Insights and ticked the consent box in Settings > AI Insights, and (3) clicks "Get AI Insights" or "Test Connection". The plugin then also asks Insightistic for the updated AI credit balance. Nothing is sent automatically.
* Service: https://api.insightistic.com (endpoint /api/plugin/ai-insights; credit balance via /api/plugin/validate)
* Terms: https://www.insightistic.com/terms/
* Privacy: https://www.insightistic.com/privacy-policy/

**IndexNow (optional, off by default)**

* Used for: notifying search engines that support IndexNow (such as Bing and Yandex) when you publish or update public content.
* Data sent: the public URLs of published or updated posts, your site's host name, and the IndexNow key. WordPress serves the verification URL ({key}.txt) under the public home URL so search engines can verify ownership.
* When: only after you explicitly turn on "Submit new and updated URLs to IndexNow" in Settings > Engagement, on publish/update. This same switch authorizes either route. With an Insightistic account connected, submissions go through api.insightistic.com; otherwise URLs go straight to https://api.indexnow.org/indexnow. If WordPress Settings > Reading has "Discourage search engines from indexing this site" enabled, new submissions are blocked and pending URLs are discarded.
* Service: https://api.indexnow.org (and api.insightistic.com when connected)
* Terms: https://www.indexnow.org/terms (and https://www.insightistic.com/terms/ when connected)
* Privacy: https://www.bing.com/indexnow and https://www.insightistic.com/privacy-policy/

**WooCommerce (local)**

* WooCommerce Intelligence reads orders and products from this site's own database. Nothing is sent externally unless you connect an Insightistic account (see below).

**Insightistic (optional, only after you connect a free account)**

* Used for: Insightistic Cloud AI, and for syncing this site to your Insightistic dashboard (GA4/GSC summaries, Cloudflare summaries if configured, WooCommerce order and product summaries, 404/broken-link summaries, and IndexNow URL submission).
* Data sent: site URL, plugin version, and the datasets above. Customer details are included only as part of the WooCommerce summary sync you start by activating the key. No payment card data is ever sent.
* When: you click Activate, Refresh, or Sync now, once a day after that via WP-Cron, and, for Cloud AI, only when you have given consent and click Get AI Insights.
* Service: api.insightistic.com and app.insightistic.com
* Terms: https://www.insightistic.com/terms/
* Privacy: https://www.insightistic.com/privacy-policy/

Disconnecting on the Insightistic > Account screen stops all calls to Insightistic.

== Changelog ==

= 4.8.4 (2026-12-28) =
* Fixed: the server-side 404 monitor no longer requires the optional mbstring function and preserves the valid UTF-8 path limit.

= 4.8.3 (2026-12-17) =
* Print or save loaded dashboard reports locally without an account or credits. Only new Cloud AI analysis uses AI credits.
* Serve the IndexNow verification URL through WordPress without writing a file in the installation directory.
* Validate settings imports and analytics JSON before use.

= 4.8.2 (2026-12-11) =
* Privacy: engagement tracking now requires explicit visitor opt-in through the WP Consent API Statistics category and stops on denial or withdrawal; the server rechecks consent for cached-page requests.
* Privacy: engagement tracking no longer reads or writes cookies and uses a page-scoped in-memory client identifier.
* Privacy: engagement events omit full URLs, query strings, search terms, form values, visible text, file names, and media URLs; page location is limited to the site origin.
* Documentation: clarify the required visitor-consent integration, consent behavior and disabled-by-default fallback.
* Privacy: IndexNow now requires the explicit Settings switch for both paired and direct submission routes; WordPress Discourage search engines blocks fresh and queued submissions.
* Fixed: turning off IndexNow authorization or discouraging search engines discards queued URLs so they cannot be sent later.
* Credentials: document the difference between an externally configured encryption key and the default key stored in the WordPress database.

= 4.8.1 (2026-12-08) =
* Restored the Do this next dashboard styling and improved action cards for narrow screens.

= 4.8.0 (2026-12-08) =
* Corrected WooCommerce gross and net revenue for fully refunded orders.
* Added a reporting currency selector so totals, charts, and Commerce AI never combine currencies.
* Failed sync pages no longer mark the WooCommerce import complete.

= 4.7.4 (2026-11-22) =

* Fix: Recover a stale IndexNow key, write the current key file, and retry queued URLs after the SaaS key is restored.

= 4.7.3 (2026-11-18) =

* Fixed: the dedicated Speed Test now uses the same PageSpeed summary, score-ring, Core Web Vitals, opportunities, and diagnostics UI as the dashboard PageSpeed tab without duplicated sections.
* Fixed: Search Console URL-prefix settings now fall back to an accessible matching domain property and preserve the `sc-domain:` format when saved.
* Improved: Cloud AI requests use a longer, endpoint-scoped timeout so Search Console and PageSpeed analyses are not cut off by the 15-second connector timeout.
* Changed: AI result actions now offer a print-ready Download Reports view that includes the loaded report data and Insightistic Cloud AI output and can be saved as PDF by the browser.
* Improved: account credit display no longer treats legacy plan limits as a live balance; it only shows a balance when the connected API returns the structured credit payload.

= 4.7.2 (2026-11-18) =

* Fixed: Top Posts now supports root-level WordPress permalinks through a bounded GA4 fallback instead of showing an empty card.
* Added: AI results render immediately below each dashboard toolbar, with metric-specific improvement keys under Overview and Search Console cards.
* Added: on-demand AI analysis controls for Search Console and PageSpeed.
* Changed: AI result branding now shows only Insightistic Cloud AI; model and skill-profile controls are no longer exposed in Settings.
* Changed: the AI connection test validates the account connection without spending an AI credit.
* Added: Account page AI credit summary and configurable extra-credit pack links (5,000 for $15, 20,000 for $49, and 50,000 for $99).
* Improved: PageSpeed dashboard reports now include category scores, AI readiness, Core Web Vitals, opportunities, and diagnostics in a cleaner layout.
* Improved: Addon cards use consistent sizing and aligned actions.
* Fixed: structured Cloud AI, license, GSC, and Cloudflare errors no longer render as `[object Object]`; nested gateway messages are extracted safely.
* Improved: Cloudflare connection tests reject a valid token for the wrong zone and explain the required site/zone match; GraphQL access-control failures now include an actionable permission message.
* Fixed: Search Console domain properties using the `sc-domain:` format are encoded correctly, and permission failures now explain how to add the service account to the exact property.
* Improved: Speed Test opportunity rows use a responsive, bounded layout for long titles/descriptions and savings values.

== Upgrade Notice ==

= 4.8.4 =
Compatibility fix for the server-side 404 monitor. Update over the existing plugin to retain settings and site pairing.

= 4.8.3 =
Free local report printing, virtual IndexNow verification and stricter JSON validation.

= 4.8.2 =
Apply this update over the existing plugin. Do not delete the plugin first; deletion may remove saved settings and site pairing.

= 4.7.2 =
AI results now appear beside the dashboard actions and KPI cards. Top Posts supports root-level permalinks, PageSpeed has richer details, and the Account page contains the AI credit view.

= 2.0.0 =
Major feature release. Adds Search Console, PageSpeed, Engagement Tracking, and 6 new dashboard cards. No breaking changes  existing GA4 credentials and settings are preserved automatically.
