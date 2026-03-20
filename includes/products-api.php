<?php
/**
 * API produits du devis - Récupération et sanitization.
 *
 * @package Divi_Quote_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Récupère les produits de devis configurés dans les options.
 *
 * @return array Tableau de produits avec id, label, description, price, image, category.
 */
function divi_quote_builder_get_products() {
	$option = get_option( 'divi_quote_builder_products', array() );
	if ( ! is_array( $option ) ) {
		return array();
	}
	$products = array();
	foreach ( $option as $index => $row ) {
		if ( empty( $row ) || ! is_array( $row ) ) {
			continue;
		}
		$id          = isset( $row['id'] ) ? sanitize_key( (string) $row['id'] ) : 'product-' . $index;
		$label       = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';
		$description = isset( $row['description'] ) ? sanitize_textarea_field( $row['description'] ) : '';
		$price       = isset( $row['price'] ) ? floatval( $row['price'] ) : 0.0;
		$image       = isset( $row['image'] ) ? esc_url_raw( $row['image'] ) : '';
		$category    = isset( $row['category'] ) ? sanitize_text_field( $row['category'] ) : '';
		if ( $label === '' ) {
			continue;
		}
		$products[] = array(
			'id'          => $id,
			'label'       => $label,
			'description' => $description,
			'price'       => $price,
			'image'       => $image,
			'category'    => $category,
		);
	}
	return apply_filters( 'divi_quote_builder_products', $products );
}

/**
 * Récupère les types de projet configurés (étape « Votre besoin »).
 *
 * @return array Tableau de { id, label, description }.
 */
function divi_quote_builder_get_project_types() {
	$option = get_option( 'divi_quote_builder_project_types', array() );
	if ( ! is_array( $option ) ) {
		return array();
	}
	$types = array();
	foreach ( $option as $index => $row ) {
		if ( empty( $row ) || ! is_array( $row ) ) {
			continue;
		}
		$id          = isset( $row['id'] ) ? sanitize_key( (string) $row['id'] ) : 'type-' . $index;
		$label       = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';
		$description = isset( $row['description'] ) ? sanitize_textarea_field( $row['description'] ) : '';
		if ( $label === '' ) {
			continue;
		}
		$types[] = array(
			'id'          => $id,
			'label'       => $label,
			'description' => $description,
		);
	}
	return apply_filters( 'divi_quote_builder_project_types', $types );
}

/**
 * Récupère les options de délai (étape « Délai & budget »).
 *
 * @return array Tableau de { id, label, description }.
 */
function divi_quote_builder_get_timeline_options() {
	$option = get_option( 'divi_quote_builder_timeline_options', array() );
	if ( ! is_array( $option ) ) {
		return array();
	}
	$options = array();
	foreach ( $option as $index => $row ) {
		if ( empty( $row ) || ! is_array( $row ) ) {
			continue;
		}
		$id          = isset( $row['id'] ) ? sanitize_key( (string) $row['id'] ) : 'timeline-' . $index;
		$label       = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';
		$description = isset( $row['description'] ) ? sanitize_textarea_field( $row['description'] ) : '';
		if ( $label === '' ) {
			continue;
		}
		$options[] = array(
			'id'          => $id,
			'label'       => $label,
			'description' => $description,
		);
	}
	return apply_filters( 'divi_quote_builder_timeline_options', $options );
}
