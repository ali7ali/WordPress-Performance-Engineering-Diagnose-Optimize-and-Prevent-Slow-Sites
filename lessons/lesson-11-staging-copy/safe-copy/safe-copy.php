<?php
/**
 * Plugin Name: Safe Copy
 * Description: Keeps a copy of the site quiet. Does nothing on the real site.
 * Version:     1.0
 */
defined( 'ABSPATH' ) || exit;

// The real site is "production". There, stop here and change nothing.
if ( 'production' === wp_get_environment_type() ) {
	return;
}

// 1. Emails: WordPress reports "sent", but nothing leaves the copy.
add_filter( 'pre_wp_mail', '__return_true', 999 );

// 2. Waiting jobs: don't start them when somebody opens the dashboard.
add_filter( 'action_scheduler_allow_async_request_runner', '__return_false', 999 );

// 3. Webhooks: don't tell other programs about test orders.
add_filter( 'woocommerce_webhook_should_deliver', '__return_false', 999 );

// 4. Search engines: ask them not to list the copy.
add_filter( 'pre_option_blog_public', '__return_zero', 999 );

// 5. A reminder in the admin bar.
add_action( 'admin_bar_menu', function ( $bar ) {
	$bar->add_node( array( 'id' => 'safe-copy', 'title' => 'COPY: ' . wp_get_environment_type() ) );
}, 999 );
