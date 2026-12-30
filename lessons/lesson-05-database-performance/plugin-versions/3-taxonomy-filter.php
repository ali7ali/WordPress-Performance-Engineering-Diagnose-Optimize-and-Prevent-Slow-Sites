<?php
/**
 * Plugin Name: Reading List (Lesson 5 demo)
 * Description: Two article lists with database mistakes in them. For a test site only.
 */
defined( 'ABSPATH' ) || exit;

// List 1: the newest 20 articles.
function reading_list_newest() {
	$query = new WP_Query( array(
		'post_type'              => 'post',
		'posts_per_page'         => 20,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false, // copied "speed tip"
	) );
	return $query->posts;
}

// List 2: the newest 20 articles for experts.
function reading_list_expert() {
	$query = new WP_Query( array(
		'post_type'      => 'post',
		'posts_per_page' => 20,
		'no_found_rows'  => true,
		'tax_query'      => array(
			array(
				'taxonomy' => 'article_level',
				'field'    => 'slug',
				'terms'    => 'expert',
			),
		),
	) );
	return $query->posts;
}

// Reads one custom field, the reading time, for every article in a list.
function reading_list_minutes( $posts ) {
	$minutes = array();
	update_meta_cache( 'post', wp_list_pluck( $posts, 'ID' ) );
	foreach ( $posts as $post ) {
		$minutes[ $post->ID ] = get_post_meta( $post->ID, 'reading_time', true );
	}
	return $minutes;
}

// Taxonomy with the same levels, already filled in for every article.
add_action( 'init', function () {
	register_taxonomy( 'article_level', 'post', array( 'public' => false ) );
} );

// Draws a list. Used by both shortcodes.
function reading_list_html( $posts ) {
	$minutes = reading_list_minutes( $posts );
	$html    = '<ol class="reading-list">';
	foreach ( $posts as $post ) {
		$html .= '<li><a href="' . esc_url( get_permalink( $post ) ) . '">' . esc_html( get_the_title( $post ) ) . '</a>'
			. '<span>' . (int) $minutes[ $post->ID ] . ' min read</span></li>';
	}
	$css = '.reading-list{list-style:none;padding:0;display:grid;grid-template-columns:1fr 1fr;gap:12px 24px}'
		. '.reading-list li{display:flex;justify-content:space-between;gap:16px;padding:14px 18px;border:1px solid #d5dbe3;border-radius:10px;font-size:17px}'
		. '.reading-list a{text-decoration:none;font-weight:600}.reading-list span{white-space:nowrap;color:#4b5563}';
	return '<style>' . $css . '</style>' . $html . '</ol>';
}

add_shortcode( 'newest_articles', function () {
	return reading_list_html( reading_list_newest() );
} );
add_shortcode( 'expert_articles', function () {
	return reading_list_html( reading_list_expert() );
} );

// Tools > Import Log. The only screen that reads the import log.
add_action( 'admin_menu', function () {
	add_management_page( 'Import Log', 'Import Log', 'manage_options', 'import-log', function () {
		$log = get_option( 'reading_list_import_log', array() );
		echo '<div class="wrap"><h1>Import Log</h1><p>' . count( $log ) . ' rows. The last ten:</p><ul>';
		foreach ( array_slice( $log, -10 ) as $row ) {
			echo '<li>' . esc_html( $row ) . '</li>';
		}
		echo '</ul></div>';
	} );
} );
