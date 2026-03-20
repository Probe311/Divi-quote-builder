<?php
/**
 * Loader PHP - Charge les modules Divi.
 *
 * @package Divi_Quote_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'ET_Builder_Element' ) ) {
	return;
}

$module_files = glob( __DIR__ . '/modules/*/*.php' );

foreach ( (array) $module_files as $module_file ) {
	if ( $module_file && preg_match( '/\/modules\/\b([^\/]+)\/\1\.php$/', $module_file ) ) {
		require_once $module_file;
	}
}
