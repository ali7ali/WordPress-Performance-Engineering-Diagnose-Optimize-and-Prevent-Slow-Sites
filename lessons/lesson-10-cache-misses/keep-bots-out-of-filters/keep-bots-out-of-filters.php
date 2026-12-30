<?php
/**
 * Plugin Name: Keep Bots Out Of Filters
 * Description: Asks bots in robots.txt not to open filtered and sorted shop pages. Don't use it if these pages should appear in Google.
 * Version: 1.0
 */

defined( 'ABSPATH' ) || exit;

add_filter( 'robots_txt', function ( $output ) {
	$rules = "User-agent: *\n";
	foreach ( array( 'filter_', 'min_price=', 'max_price=', 'orderby=' ) as $part ) {
		$rules .= "Disallow: /*?*$part\n";
	}
	return str_replace( "User-agent: *\n", $rules, str_replace( "\r\n", "\n", $output ) );
}, 20 );
