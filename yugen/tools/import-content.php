<?php
/**
 * WP-CLI entry point:
 *   wp eval-file wp-content/themes/yugen/tools/import-content.php
 *
 * @package Yugen
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( "Run with: wp eval-file wp-content/themes/yugen/tools/import-content.php\n" );
}

if ( 'yugen' !== get_template() ) {
	WP_CLI::error( 'Activate the "yugen" theme first: wp theme activate yugen' );
}

$result = yugen_import_content();
if ( is_wp_error( $result ) ) {
	WP_CLI::error( $result->get_error_message() );
}
foreach ( $result as $line ) {
	WP_CLI::log( $line );
}
WP_CLI::success( 'Yugen starter content imported.' );
