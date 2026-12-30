<?php
/**
 * Plugin Name: Store Finder (Lesson 6 demo)
 * Description: Shows a list of pick-up points. It has a mistake in it. For a test site only.
 * Version: 1.0
 */
defined( 'ABSPATH' ) || exit;

add_action( 'init', 'store_finder_prepare' );

// Reads the file and sorts all the pick-up points by city.
function store_finder_prepare() {
	global $store_finder_points;
	do_action( 'qm/start', 'store-finder' );

	$file   = plugin_dir_path( __FILE__ ) . 'pickup-points.json';
	$points = json_decode( file_get_contents( $file ), true );

	usort( $points, function ( $a, $b ) {
		return strcmp( $a['city'] . $a['street'], $b['city'] . $b['street'] );
	} );

	$store_finder_points = $points;
	do_action( 'qm/stop', 'store-finder' );
}

// Shows the first pick-up points on the page that has [store_finder].
function store_finder_show() {
	global $store_finder_points;

	$html = '<ul class="store-finder">';
	foreach ( array_slice( $store_finder_points, 0, 12 ) as $point ) {
		$html .= '<li><strong>' . esc_html( $point['city'] ) . '</strong> ' . esc_html( $point['street'] ) . '</li>';
	}
	return $html . '</ul>';
}
add_shortcode( 'store_finder', 'store_finder_show' );
