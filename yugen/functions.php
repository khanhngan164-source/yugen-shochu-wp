<?php
/**
 * Yugen theme bootstrap.
 *
 * @package Yugen
 */

defined( 'ABSPATH' ) || exit;

define( 'YUGEN_VERSION', '1.0.0' );
define( 'YUGEN_DIR', get_template_directory() );
define( 'YUGEN_URI', get_template_directory_uri() );

require YUGEN_DIR . '/inc/helpers.php';
require YUGEN_DIR . '/inc/setup.php';
require YUGEN_DIR . '/inc/cleanup.php';
require YUGEN_DIR . '/inc/assets.php';
require YUGEN_DIR . '/inc/customizer.php';
require YUGEN_DIR . '/inc/acf.php';
require YUGEN_DIR . '/inc/acts.php';
require YUGEN_DIR . '/inc/polylang.php';
require YUGEN_DIR . '/inc/seo.php';
require YUGEN_DIR . '/inc/importer.php';
