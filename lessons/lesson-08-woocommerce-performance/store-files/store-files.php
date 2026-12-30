<?php
/**
 * Plugin Name:      Store Files on Store Pages
 * Description:      Blog posts load without WooCommerce's general styles and scripts.
 * Version:          1.0
 * Requires Plugins: woocommerce
 */

defined( 'ABSPATH' ) || exit;

function store_files_remove_from_posts() {
	if ( ! is_singular( 'post' ) ) {
		return;
	}

	$content = get_post()->post_content;
	if ( str_contains( $content, 'wp:woocommerce/' ) || preg_match( '/\[\w*(product|cart|woocommerce)/', $content ) ) {
		return;
	}

	wp_dequeue_style( 'woocommerce-general' );
	wp_dequeue_style( 'woocommerce-layout' );
	wp_dequeue_style( 'woocommerce-smallscreen' );
	wp_dequeue_style( 'woocommerce-blocktheme' );

	wp_dequeue_script( 'woocommerce' );
	wp_dequeue_script( 'wc-add-to-cart' );
}
add_action( 'wp_enqueue_scripts', 'store_files_remove_from_posts', 99 );
