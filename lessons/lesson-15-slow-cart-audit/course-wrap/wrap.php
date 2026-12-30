<?php
/**
 * Plugin Name: Lesson 15 Gift Wrap Lab
 * Description: Local training only. Includes deliberately broken releases.
 * Version: 1.0
 */
namespace Course\Wrap;

use Automattic\WooCommerce\StoreApi\Schemas\V1\CartSchema;

defined( 'ABSPATH' ) || exit;
if ( 'https://performance-demo.local' !== home_url() ) {
	return;
}
function release() {
	return trim( file_get_contents( __DIR__ . '/release.txt' ) );
}
function count_units( $mode, &$seen ) {
	$items = WC()->cart->get_cart();
	$ids   = array_unique( array_column( $items, 'product_id' ) );
	if ( 'update' === $mode ) {
		$products = wc_get_products( array(
			'status' => 'publish',
			'limit'  => -1,
		) );
		$ids = array_map( static fn( $p ) => $p->get_id(), $products );
	}
	$eligible = array();
	foreach ( $ids as $id ) {
		++$seen;
		if ( has_term( 'lesson-wrap', 'product_tag', $id ) ) {
			$eligible[ $id ] = true;
		}
	}
	$units = 0;
	foreach ( $items as $item ) {
		if ( isset( $eligible[ $item['product_id'] ] ) ) {
			$units += $item['quantity'];
		}
	}
	return $units;
}
function offer() {
	$mode  = release();
	$seen  = 0;
	$start = hrtime( true );
	// Deliberately wrong. Never share this count between shoppers.
	$units = 'shared' === $mode ? get_transient( 'course15_units' ) : false;
	if ( false === $units ) {
		$units = count_units( $mode, $seen );
		if ( 'shared' === $mode ) {
			set_transient( 'course15_units', $units, MINUTE_IN_SECONDS );
		}
	}
	if ( is_file( __DIR__ . '/trace.on' ) ) {
		$ms = ( hrtime( true ) - $start ) / 1e6;
		Trace::add( $ms, $seen );
	}
	return array( 'units' => (int) $units );
}
add_action( 'woocommerce_blocks_loaded', static function () {
	if ( 'off' === release() ) {
		return;
	}
	woocommerce_store_api_register_endpoint_data( array(
		'endpoint'        => CartSchema::IDENTIFIER,
		'namespace'       => 'course-wrap',
		'data_callback'   => __NAMESPACE__ . '\\offer',
		'schema_callback' => static fn() => array(
			'units' => array( 'type' => 'integer', 'readonly' => true ),
		),
		'schema_type'     => ARRAY_A,
	) );
} );
if ( is_file( __DIR__ . '/trace.on' ) ) {
	require __DIR__ . '/trace.php';
}

