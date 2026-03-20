<?php
/**
 * Plugin Name: Divi Quote Builder
 * Plugin URI: https://github.com/divi-quote-builder
 * Description: Créateur de devis en ligne compatible Divi : formulaire conditionnel, produits personnalisables (label, visuel, prix), module Divi dédié.
 * Version: 1.0.0
 * Author: Divi Quote Builder
 * Text Domain: divi-quote-builder
 * Domain Path: /languages
 * Requires at least: 5.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'DIVI_QUOTE_BUILDER_VERSION', '1.0.0' );
define( 'DIVI_QUOTE_BUILDER_PATH', plugin_dir_path( __FILE__ ) );
define( 'DIVI_QUOTE_BUILDER_URL', plugin_dir_url( __FILE__ ) );

require_once DIVI_QUOTE_BUILDER_PATH . 'includes/products-api.php';
require_once DIVI_QUOTE_BUILDER_PATH . 'includes/class-quote-submit.php';
new Divi_Quote_Builder_Quote_Submit();

if ( is_admin() ) {
	require_once DIVI_QUOTE_BUILDER_PATH . 'includes/class-admin-products.php';
	new Divi_Quote_Builder_Admin_Products();
}

/**
 * Charge les modules Divi au bon moment.
 */
function divi_quote_builder_load_modules() {
	if ( defined( 'DIVI_QUOTE_BUILDER_DISABLE_MODULES' ) && DIVI_QUOTE_BUILDER_DISABLE_MODULES ) {
		return;
	}
	if ( ! class_exists( 'ET_Builder_Module' ) ) {
		return;
	}
	try {
		require_once DIVI_QUOTE_BUILDER_PATH . 'includes/loader.php';
	} catch ( Throwable $e ) {
		if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
			error_log( 'Divi Quote Builder: ' . $e->getMessage() );
		}
	}
}

add_action( 'et_builder_ready', 'divi_quote_builder_load_modules', 999 );

/**
 * Enqueue styles et scripts pour le front (pages avec Divi).
 */
function divi_quote_builder_enqueue_assets() {
	$load = is_singular() && ( class_exists( 'ET_Builder_Plugin' ) || function_exists( 'et_setup_theme' ) );
	if ( function_exists( 'et_core_is_fb_enabled' ) && et_core_is_fb_enabled() ) {
		$load = true;
	}
	if ( ! $load ) {
		return;
	}

	wp_enqueue_style(
		'divi-quote-builder',
		DIVI_QUOTE_BUILDER_URL . 'assets/css/front.css',
		array(),
		DIVI_QUOTE_BUILDER_VERSION
	);

	wp_enqueue_script(
		'divi-quote-builder',
		DIVI_QUOTE_BUILDER_URL . 'assets/js/front.js',
		array( 'jquery' ),
		DIVI_QUOTE_BUILDER_VERSION,
		true
	);

	wp_localize_script(
		'divi-quote-builder',
		'diviQuoteBuilder',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'divi_quote_builder_submit' ),
		)
	);
}

add_action( 'wp_enqueue_scripts', 'divi_quote_builder_enqueue_assets', 20 );

/**
 * Charge les styles de la liste des modules dans l'admin / Visual Builder.
 */
function divi_quote_builder_enqueue_admin_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$is_divi = false;
	if ( $screen ) {
		$is_divi = (
			strpos( $screen->id, 'et_theme_builder' ) !== false ||
			strpos( $screen->id, 'divi' ) !== false
		);
	}
	if ( ! $is_divi && isset( $_GET['page'] ) && strpos( (string) $_GET['page'], 'et_' ) === 0 ) {
		$is_divi = true;
	}
	if ( ! $is_divi && isset( $_GET['et_fb'] ) && $_GET['et_fb'] === '1' ) {
		$is_divi = true;
	}
	if ( ! $is_divi ) {
		return;
	}
	wp_enqueue_style(
		'divi-quote-builder-module-list',
		DIVI_QUOTE_BUILDER_URL . 'assets/css/module-list.css',
		array(),
		DIVI_QUOTE_BUILDER_VERSION
	);
}

add_action( 'admin_enqueue_scripts', 'divi_quote_builder_enqueue_admin_styles', 20 );
