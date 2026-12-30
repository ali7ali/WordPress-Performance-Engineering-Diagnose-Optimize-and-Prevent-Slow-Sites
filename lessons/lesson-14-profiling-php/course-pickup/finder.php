<?php
/**
 * Plugin Name: Lesson 14 Pickup Finder
 * Description: Local training fixture for Performance Demo only.
 */
namespace Course\Pickup;
defined( 'ABSPATH' ) || exit;

function compare( $a, $b ) {
    return strcmp( $a['city'] . $a['street'], $b['city'] . $b['street'] );
}

function prepare( $version ) {
    $files = array( 'A' => 'source', 'B' => 'ordered', 'C' => 'first' );
    if ( ! isset( $files[ $version ] ) ) {
        return array();
    }
    $path = __DIR__ . '/' . $files[ $version ] . '.json';
    if ( ! is_readable( $path ) ) {
        return array();
    }
    $points = json_decode( file_get_contents( $path ), true );
    if ( ! is_array( $points ) ) {
        return array();
    }
    if ( 'A' === $version ) {
        usort( $points, __NAMESPACE__ . '\\compare' );
    }
    return array_slice( $points, 0, 12 );
}

function show() {
    $version = trim( file_get_contents( __DIR__ . '/variant.txt' ) );
    $points  = prepare( $version );
    if ( ! $points ) {
        return '<p>Pickup list unavailable.</p>';
    }
    $html = '<ul class="store-finder">';
    foreach ( $points as $point ) {
        $html .= '<li><strong>' . esc_html( $point['city'] ) . '</strong> ' .
            esc_html( $point['street'] ) . '</li>';
    }
    return $html . '</ul>';
}
add_shortcode( 'store_finder', __NAMESPACE__ . '\\show' );

// Local diagnostic only. A cached page repeats this value.
add_action( 'send_headers', static function () {
    header( 'X-Pickup-Request: ' . wp_generate_uuid4() );
} );
