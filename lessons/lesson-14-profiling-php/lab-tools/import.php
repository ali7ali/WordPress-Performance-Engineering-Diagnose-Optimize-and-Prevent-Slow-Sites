<?php
// CLI only, kept outside the site. Choose the generated file being tested.
if ( PHP_SAPI !== 'cli' ) {
    exit( 1 );
}
$dir = realpath( __DIR__ . '/../../../../lab-sites/perf-demo/app/public/wp-content/plugins/course-pickup' );
if ( ! $dir || ! in_array( $argv[1], array( 'ordered', 'first' ), true ) ) {
    exit( 1 );
}
$start = hrtime( true );
$points = json_decode( file_get_contents( $dir . '/source.json' ), true );
if ( ! is_array( $points ) || ! array_is_list( $points ) || ! $points ) {
    fwrite( STDERR, "Rejected import. Invalid location list.\n" );
    exit( 2 );
}
foreach ( $points as $point ) {
    foreach ( array( 'city', 'street' ) as $key ) {
        if ( ! is_string( $point[ $key ] ?? null ) || '' === trim( $point[ $key ] ) ) {
            fwrite( STDERR, "Rejected import. Missing city or street.\n" );
            exit( 2 );
        }
    }
}
usort( $points, static function ( $a, $b ) {
    return strcmp( $a['city'] . $a['street'], $b['city'] . $b['street'] );
} );
if ( 'first' === $argv[1] ) {
    $points = array_slice( $points, 0, 12 );
}
$data = json_encode( $points, JSON_THROW_ON_ERROR );
$file = $dir . '/' . $argv[1] . '.json';
$tmp = $file . '.new';
if ( file_put_contents( $tmp, $data ) !== strlen( $data ) || ! rename( $tmp, $file ) ) {
    fwrite( STDERR, "Unable to replace the generated list.\n" );
    exit( 3 );
}
printf( "%s imported in %s ms\n", $argv[1], ( hrtime( true ) - $start ) / 1e6 );
