<?php
// Saves a large import log as one option, the way a plugin might. For a test site only.
$log = array();
for ( $i = 1; $i <= 30000; $i++ ) {
	$log[] = "Row $i: article imported, no changes needed, checked by the import tool.";
}
delete_option( 'reading_list_import_log' );

if ( 'ask' === ( $args[0] ?? '' ) ) {
	add_option( 'reading_list_import_log', $log, '', true ); // asks for autoload
} else {
	add_option( 'reading_list_import_log', $log );           // lets WordPress decide
}
echo 'Saved ' . strlen( maybe_serialize( $log ) ) . " bytes\n";
