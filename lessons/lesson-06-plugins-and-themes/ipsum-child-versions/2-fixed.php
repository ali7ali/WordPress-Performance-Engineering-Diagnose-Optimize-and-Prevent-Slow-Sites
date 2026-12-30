<?php
// Loads the files of the video player.
function ipsum_child_player_files() {
	if ( ! is_page( 'shop-tour' ) ) {
		return;
	}
	wp_enqueue_style( 'wp-mediaelement' );
	wp_enqueue_script( 'wp-mediaelement' );
}
add_action( 'wp_enqueue_scripts', 'ipsum_child_player_files' );
