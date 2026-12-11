Subject: Insightistic plugin review follow-up

Hello,

Thank you for reviewing the existing Insightistic submission. We prepared an updated candidate package and reviewed the engagement-tracking and IndexNow data flows and their disclosures.

Engagement tracking requires the administrator's module setting and an explicit visitor grant for the Statistics category through a consent manager integrated with the WP Consent API in opt-in mode. The plugin does not present a visitor-consent prompt. Missing consent, denial, or withdrawal blocks the browser event and the server rechecks consent before forwarding, including for requests from cached pages. Events use no Insightistic cookies/browser storage, send only the site origin, and omit raw URLs, search terms, form values and visible text.

IndexNow requires the administrator to enable its feature switch for either submission route. Connected sites use the Insightistic connector endpoint; unconnected sites use the public IndexNow endpoint. WordPress's Discourage search engines setting blocks submissions, and pending URLs are cleared when the switch is off or search indexing is discouraged.

We also clarified the credential-encryption storage model and preserved existing encrypted settings and legacy migration support.

We will provide exact package details and WordPress 7.2 test results, with a point-by-point response to the review notes, after confirming the original checklist for this existing submission.

Regards,
WordPressistic
