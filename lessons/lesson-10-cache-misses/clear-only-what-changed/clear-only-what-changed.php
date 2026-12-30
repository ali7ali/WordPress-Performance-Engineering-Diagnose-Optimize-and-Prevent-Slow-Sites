<?php
/**
 * Plugin Name: Clear Only What Changed
 * Description: When a product is saved, Hummingbird clears the product, its categories and the shop page. Not the whole site.
 * Version: 1.0
 */

defined( 'ABSPATH' ) || exit;

// Hummingbird knows blog categories. This adds the product categories and tags.
add_filter( 'wphb_page_cache_custom_terms', function ( $terms ) {
	return array_merge( $terms, array( 'product_cat', 'product_tag' ) );
} );

// A product was saved, on the screen or by an import.
add_action( 'woocommerce_update_product', function ( $product_id ) {
	do_action( 'wphb_clear_page_cache', $product_id );
	do_action( 'wphb_clear_page_cache', wc_get_page_id( 'shop' ) );
} );
