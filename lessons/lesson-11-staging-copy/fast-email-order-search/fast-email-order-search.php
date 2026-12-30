<?php
/**
 * Plugin Name: Fast Email Order Search
 * Description: A full email address in the order search uses WooCommerce's own fast "Customer Email" search.
 * Version:     1.0
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_shop_order_list_table_prepare_items_query_args', function ( $args ) {
	$filter = $args['search_filter'] ?? 'all';

	// Only for "All", and only when the search is one full email address.
	if ( 'all' === $filter && is_email( $args['s'] ?? '' ) ) {
		$args['search_filter'] = 'customer_email';
	}

	return $args;
} );
