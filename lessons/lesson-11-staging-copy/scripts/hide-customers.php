<?php
// Gives every customer a made-up name and email. Keeps every order. Run on a copy only:
//   wp eval-file hide-customers.php
if ( 'production' === wp_get_environment_type() ) {
	WP_CLI::error( 'This is the real site. Nothing was changed.' );
}
global $wpdb;
$p   = $wpdb->prefix;
$run = function ( $label, $sql ) use ( $wpdb ) {
	$rows = $wpdb->query( $sql );
	if ( false === $rows ) {
		WP_CLI::error( "$label: $wpdb->last_error" );
	}
	WP_CLI::log( "$label: $rows rows" );
};

// 1. One number for each real email address, so a returning customer stays one customer.
$wpdb->query( "CREATE TEMPORARY TABLE people (n INT AUTO_INCREMENT PRIMARY KEY, first VARCHAR(20), last VARCHAR(20), UNIQUE KEY (old))
	SELECT DISTINCT billing_email AS old FROM {$p}wc_orders WHERE billing_email <> ''" );
$run( 'Made-up names', "UPDATE people SET
	first = ELT(1 + n % 10, 'Alex','Bo','Chris','Dana','Eli','Fran','Gale','Hollis','Indy','Jo'),
	last  = ELT(1 + n DIV 10 % 20, 'Apple','Birch','Cedar','Daisy','Elm','Fern','Grape','Hazel','Iris','Juniper','Kiwi','Lemon','Maple','Nettle','Olive','Pine','Quince','Rowan','Sage','Tulip')" );

// 2. Names and addresses, then the text that the order search reads.
$run( 'Addresses', "UPDATE {$p}wc_orders o STRAIGHT_JOIN {$p}wc_order_addresses a ON a.order_id = o.id STRAIGHT_JOIN people c ON c.old = o.billing_email SET
	a.first_name = c.first, a.last_name = c.last, a.company = '', a.address_1 = CONCAT(c.n, ' Example Street'), a.address_2 = '',
	a.city = 'Example Town', a.postcode = LPAD(c.n, 5, '0'), a.phone = IF(a.phone = '', '', LPAD(c.n, 10, '0')),
	a.email = IF(a.email IS NULL, NULL, CONCAT('customer', c.n, '@example.com'))" );
$run( 'Search text', "UPDATE {$p}wc_order_addresses a STRAIGHT_JOIN {$p}wc_orders_meta m
	ON a.order_id = m.order_id AND m.meta_key = CONCAT('_', a.address_type, '_address_index') SET
	m.meta_value = CONCAT_WS(' ', a.first_name, a.last_name, a.company, a.address_1, a.address_2, a.city, a.state, a.postcode, a.country, a.email, a.phone)" );

// 3. The orders themselves, last, because step 2 needs the old email address.
$run( 'Orders', "UPDATE {$p}wc_orders o STRAIGHT_JOIN people c ON c.old = o.billing_email SET
	o.billing_email = CONCAT('customer', c.n, '@example.com'), o.ip_address = '', o.user_agent = '', o.customer_note = '',
	o.transaction_id = IF(o.transaction_id = '', '', CONCAT('test_', MD5(o.id)))" );

// 4. Accounts of customers. Administrators and shop managers keep theirs.
$run( 'Accounts', "UPDATE {$p}users u JOIN {$p}usermeta r ON r.user_id = u.ID AND r.meta_key = '{$p}capabilities' AND r.meta_value LIKE '%\"customer\"%' SET
	u.user_login = CONCAT('user', u.ID), u.user_nicename = CONCAT('user', u.ID), u.display_name = CONCAT('User ', u.ID),
	u.user_email = CONCAT('user', u.ID, '@example.com'), u.user_pass = ''" );
$run( 'Account details', "UPDATE {$p}usermeta m JOIN {$p}usermeta r ON r.user_id = m.user_id AND r.meta_key = '{$p}capabilities' AND r.meta_value LIKE '%\"customer\"%' SET
	m.meta_value = '' WHERE m.meta_key IN ('first_name','last_name','nickname','description') OR m.meta_key LIKE 'billing\\_%' OR m.meta_key LIKE 'shipping\\_%'" );
$run( 'Customer report', "UPDATE {$p}wc_customer_lookup SET username = '', first_name = '', last_name = '', email = CONCAT('report', customer_id, '@example.com'), postcode = '', city = '', state = ''" );
$run( 'Comments', "UPDATE {$p}comments SET comment_author = 'Somebody', comment_author_email = '', comment_author_IP = '', comment_agent = '' WHERE comment_type <> 'order_note'" );
$run( 'Order notes', "UPDATE {$p}comments SET comment_content = 'Order note' WHERE comment_type = 'order_note'" );
wp_cache_flush();
WP_CLI::success( 'The customers are made up now. The orders are still here.' );
