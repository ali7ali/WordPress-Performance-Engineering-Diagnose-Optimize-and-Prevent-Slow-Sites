<?php
// Clears only the pages and products that contain the new text.
// Use: wp eval-file clear-changed-pages.php "555-0178"
global $wpdb;

$text = $args[0] ?? '';
if ( '' === $text ) {
	WP_CLI::error( 'Which text did you put in?' );
}

// 1. Ask the database directly: which pages and products have the new text?
$like = '%' . $wpdb->esc_like( $text ) . '%';
$ids  = $wpdb->get_col( $wpdb->prepare(
	"SELECT ID FROM $wpdb->posts
	 WHERE post_status = 'publish' AND ( post_content LIKE %s OR post_excerpt LIKE %s )",
	$like,
	$like
) );

// 2. Remove the old copy of each one from Redis.
foreach ( $ids as $id ) {
	clean_post_cache( (int) $id );
	WP_CLI::log( 'Cleared: ' . get_the_title( $id ) );
}
WP_CLI::success( count( $ids ) . ' cleared. Now clear the page cache too.' );
