<?php
/**
 * Plugin Name: Slow Cause (course demo — Lesson 3)
 * Description: Injects ONE honest, measurable performance problem so you can diagnose it with Query Monitor. Activate it and the page slows down; deactivate it and the page recovers. For a LOCAL teaching site only — never install this on a production site.
 * Version: 1.0
 * Author: Ali Ali
 * License: GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct file access.
}

/**
 * ── WHAT THIS PLUGIN DOES ────────────────────────────────────────────────
 * On every public page load it makes ONE external HTTP request to a
 * deliberately slow endpoint, inside the `template_redirect` hook. That call
 * blocks the PHP process until the remote server answers, so the whole page
 * waits for it before any HTML comes back. The server response time (TTFB)
 * goes up by roughly the endpoint's delay.
 *
 * The point of the lesson is the REVEAL, not the trick: Query Monitor's
 * "HTTP API Calls" panel shows this exact request — the URL, how long it took,
 * and the callback that fired it (`slow_cause_make_remote_call`). The same
 * vague symptom, "the site is slow," resolves to a named layer (an external
 * HTTP call) and a named component (this callback), from evidence.
 *
 * This is the honest stand-in for a real cause: a plugin that calls a payment
 * gateway, a license server, a social feed, or a shipping API on the front end
 * and blocks the page while it waits.
 * ─────────────────────────────────────────────────────────────────────────
 */

/**
 * The slow endpoint to call.
 *
 * Default: httpbin's delay route, which sleeps for the number of seconds in
 * the URL before answering. It needs internet access on the machine that runs
 * WordPress. Change the trailing number to change the delay (in seconds).
 *
 * FULLY LOCAL ALTERNATIVE (no internet, fully reproducible): run the small
 * slow endpoint from the course files as its OWN tiny server, outside your
 * WordPress site. In Local, right-click the site, choose "Open site shell",
 * then run (from the folder that holds `slow-endpoint`):
 *
 *     php -S 127.0.0.1:18930 -t slow-endpoint
 *
 * and set the constant in wp-config.php:
 *     define( 'SLOW_CAUSE_ENDPOINT', 'http://127.0.0.1:18930/' );
 *
 * Why not put the slow file inside the same site? Two reasons we hit in the
 * course lab: (1) WordPress checks HTTPS certificates against its own list,
 * so a call to Local's self-signed https://*.local address fails at once with
 * "cURL error 60" and nothing slows down; (2) Local gives a site only two PHP
 * workers, so a slow file on the same site ties up one of them and the
 * timings stop being clean.
 * You can define it in wp-config.php to override the default below.
 */
if ( ! defined( 'SLOW_CAUSE_ENDPOINT' ) ) {
	define( 'SLOW_CAUSE_ENDPOINT', 'https://httpbin.org/delay/1' );
}

/**
 * How long the request waits before giving up, in seconds. Keep this LONGER
 * than the endpoint's delay so the call actually completes and is measured.
 */
if ( ! defined( 'SLOW_CAUSE_TIMEOUT' ) ) {
	define( 'SLOW_CAUSE_TIMEOUT', 10 );
}

add_action( 'template_redirect', 'slow_cause_make_remote_call' );

/**
 * Make one blocking external HTTP call on the front end.
 *
 * Runs only for normal public page views — never in the admin, during cron,
 * REST, or AJAX — so the demo stays predictable and you measure the front-end
 * page the way a visitor sees it.
 */
function slow_cause_make_remote_call() {
	if ( is_admin() || wp_doing_cron() || wp_doing_ajax() ) {
		return;
	}

	// ONE blocking external call. The page cannot finish until this returns.
	$response = wp_remote_get(
		SLOW_CAUSE_ENDPOINT,
		array(
			'timeout' => SLOW_CAUSE_TIMEOUT,
		)
	);

	// The result is intentionally unused — the cost we are demonstrating is the
	// wait for the call itself, not the data it returns. Query Monitor records
	// the call either way. If the endpoint is unreachable, the page still
	// loads; the slowness is the waiting, not the response body.
	unset( $response );
}
