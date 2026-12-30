<?php
if ( ! defined( 'WP_CLI' ) || 'https://performance-demo.local' !== home_url() ) {
    exit( 1 );
}
if ( wc_get_product_id_by_sku( 'course15-1' ) ) {
    WP_CLI::error( 'Existing test products' );
}
for ( $i = 1; $i <= 240; ++$i ) {
    $p = new WC_Product_Simple();
    $p->set_name( 'Local accessory ' . $i );
    $p->set_sku( 'course15-' . $i );
    $p->set_regular_price( '10' );
    $p->set_catalog_visibility( 'hidden' );
    $p->set_status( 'publish' );
    $p->save();
    if ( 0 === $i % 40 ) {
        WP_CLI::log( 'Created ' . $i );
    }
}
WP_CLI::log( 'Published products: ' . wp_count_posts( 'product' )->publish );
