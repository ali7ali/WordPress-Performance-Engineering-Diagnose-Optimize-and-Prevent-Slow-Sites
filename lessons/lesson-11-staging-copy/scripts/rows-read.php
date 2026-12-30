<?php
// How many rows does the database read for one order search? Run on the copy:
//   wp eval-file rows-read.php customer9999@example.com
global $wpdb;
$count = fn() => (int) $wpdb->get_var( "SELECT SUM(VARIABLE_VALUE) FROM performance_schema.session_status WHERE VARIABLE_NAME LIKE 'Handler\_read%'" );
$count(); $own = $count(); $own = $count() - $own; // the counter reads some rows itself
$orders = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}wc_orders" );
foreach ( array( 'all', 'customer_email' ) as $filter ) {
	$start = $count();
	$found = wc_get_orders( array( 's' => $args[0], 'search_filter' => $filter, 'limit' => 20, 'return' => 'ids', 'type' => 'shop_order' ) );
	$rows  = $count() - $start - $own;
	WP_CLI::log( sprintf( '%-15s orders in the shop: %s   found: %d   rows read: %s', $filter, number_format( $orders ), count( $found ), number_format( $rows ) ) );
}
