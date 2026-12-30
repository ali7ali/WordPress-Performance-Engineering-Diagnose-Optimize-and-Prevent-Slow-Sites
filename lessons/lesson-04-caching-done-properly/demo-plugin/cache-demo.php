<?php
/**
 * Plugin Name: Lesson 4 — Cache Demo
 * Description: A controlled, honest demonstration of result (object) caching.
 *              Adds a [expensive_demo] shortcode that runs repeated, uncached
 *              database work — then can serve the same result from a transient.
 *              Used to MEASURE the difference in Query Monitor (queries + time).
 * Version:     1.0
 * Author:      WordPress Performance Course
 *
 * HOW TO USE
 *   1. Copy this file into:  app\public\wp-content\mu-plugins\
 *      (create the mu-plugins folder if it does not exist — mu = "must use",
 *       these plugins load automatically with no activation step.)
 *   2. In WP Admin, create a Page titled "Cache Demo" and put the shortcode
 *      [expensive_demo] in its content. Publish it.
 *   3. Open the page logged in as admin and read Query Monitor:
 *        - /cache-demo/?fresh=1   -> bypasses the cache: runs the expensive work
 *        - /cache-demo/           -> serves the stored result (cache hit)
 *        - /cache-demo/?clear=1   -> deletes the stored result (then recomputes)
 *
 * WHAT IT PROVES
 *   The expensive path runs ITERATIONS repeated database queries every time.
 *   The cached path runs ZERO of them — the result is read from one transient.
 *   This is the principle a persistent object cache (e.g. Redis) applies to the
 *   whole site's repeated queries. Here it is shown with the same WordPress
 *   caching API, using a transient so it works on a bare LocalWP install with
 *   no external services.
 *
 *   This is a CONTROLLED demo of a real mechanism — not a fake benchmark.
 *   The work below is genuine database work; we simply repeat it to make the
 *   cost large enough to see clearly on screen.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

// Number of times the "expensive" query is repeated. Raise if your machine is
// fast and the difference is too small to see; lower if the page is too slow.
if ( ! defined( 'CACHE_DEMO_ITERATIONS' ) ) {
	define( 'CACHE_DEMO_ITERATIONS', 250 );
}

const CACHE_DEMO_TRANSIENT = 'lesson4_expensive_demo_result';

/**
 * The genuinely expensive operation: repeated, uncached aggregate queries.
 * Each iteration asks the database to count published posts — a real query
 * that a real plugin might run on every request without caching the result.
 */
function cache_demo_run_expensive_work() {
	global $wpdb;
	$total = 0;
	for ( $i = 0; $i < CACHE_DEMO_ITERATIONS; $i++ ) {
		// A real SQL query, executed every loop — this is the "uncached repeated
		// database work" that object caching is designed to remove.
		$count  = (int) $wpdb->get_var(
			"SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_status = 'publish'"
		);
		$total += $count;
	}
	return $total;
}

/**
 * Shortcode: [expensive_demo]
 */
function cache_demo_shortcode() {
	// Allow ?clear=1 to wipe the stored result for a clean before/after.
	if ( isset( $_GET['clear'] ) ) {
		delete_transient( CACHE_DEMO_TRANSIENT );
	}

	$start  = microtime( true );
	$bypass = isset( $_GET['fresh'] ); // ?fresh=1 forces the expensive path
	$source = '';

	if ( ! $bypass && false !== ( $cached = get_transient( CACHE_DEMO_TRANSIENT ) ) ) {
		// CACHE HIT: zero expensive queries run.
		$result = $cached;
		$source = 'SERVED FROM CACHE (transient) — 0 expensive queries';
	} else {
		// CACHE MISS / BYPASS: run the real expensive work.
		$result = cache_demo_run_expensive_work();
		set_transient( CACHE_DEMO_TRANSIENT, $result, 5 * MINUTE_IN_SECONDS );
		$source = sprintf(
			'COMPUTED FRESH — %d expensive queries just ran',
			CACHE_DEMO_ITERATIONS
		);
	}

	$ms = round( ( microtime( true ) - $start ) * 1000, 1 );

	// Render a clear on-screen readout for the recording.
	return sprintf(
		'<div style="border:2px solid #c8d0d8;border-radius:10px;padding:18px 22px;font-family:Arial,sans-serif;max-width:640px;">
			<div style="font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.04em;color:#53616f;">Cache demo</div>
			<div style="font-size:30px;font-weight:700;color:#17202a;margin:6px 0;">%s</div>
			<div style="font-size:16px;color:%s;font-weight:700;">%s</div>
			<div style="font-size:14px;color:#53616f;margin-top:8px;">This block&rsquo;s work took <strong>%s ms</strong>. Compare the total page time and query count in Query Monitor.</div>
			<div style="font-size:13px;color:#8b98a5;margin-top:6px;">URLs: <code>?fresh=1</code> bypass cache &nbsp;·&nbsp; <code>?clear=1</code> reset &nbsp;·&nbsp; plain = cache hit</div>
		</div>',
		esc_html( (string) $result ),
		( 0 === strpos( $source, 'SERVED' ) ) ? '#116329' : '#b42318',
		esc_html( $source ),
		esc_html( (string) $ms )
	);
}
add_shortcode( 'expensive_demo', 'cache_demo_shortcode' );
