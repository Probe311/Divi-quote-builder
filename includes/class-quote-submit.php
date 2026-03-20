<?php
/**
 * Traitement de la soumission du formulaire de devis (AJAX + email).
 *
 * @package Divi_Quote_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Divi_Quote_Builder_Quote_Submit
 */
class Divi_Quote_Builder_Quote_Submit {

	/**
	 * Initialise les hooks AJAX.
	 */
	public function __construct() {
		add_action( 'wp_ajax_divi_quote_builder_submit', array( $this, 'handle_submit' ) );
		add_action( 'wp_ajax_nopriv_divi_quote_builder_submit', array( $this, 'handle_submit' ) );
	}

	/**
	 * Traite la soumission du formulaire de devis.
	 */
	public function handle_submit() {
		if ( ! check_ajax_referer( 'divi_quote_builder_submit', 'nonce', false ) ) {
			wp_send_json_error( array( 'message' => __( 'Erreur de sécurité. Veuillez recharger la page.', 'divi-quote-builder' ) ) );
		}

		$products        = isset( $_POST['products'] ) && is_array( $_POST['products'] ) ? wp_unslash( $_POST['products'] ) : array();
		$total           = isset( $_POST['total'] ) ? floatval( $_POST['total'] ) : 0;
		$project_type    = isset( $_POST['project_type'] ) ? sanitize_text_field( wp_unslash( $_POST['project_type'] ) ) : '';
		$timeline        = isset( $_POST['timeline'] ) ? sanitize_text_field( wp_unslash( $_POST['timeline'] ) ) : '';
		$budget_range    = isset( $_POST['budget_range'] ) ? floatval( $_POST['budget_range'] ) : 0;
		$project_details = isset( $_POST['project_details'] ) ? sanitize_textarea_field( wp_unslash( $_POST['project_details'] ) ) : '';
		$name            = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
		$company         = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
		$email           = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
		$phone           = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
		$message         = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

		$products_sanitized = array();
		foreach ( $products as $p ) {
			if ( ! is_array( $p ) ) {
				continue;
			}
			$id    = isset( $p['id'] ) ? sanitize_key( $p['id'] ) : '';
			$price = isset( $p['price'] ) ? floatval( $p['price'] ) : 0;
			$qty   = isset( $p['qty'] ) ? max( 1, (int) $p['qty'] ) : 1;
			if ( $id !== '' ) {
				$products_sanitized[] = array( 'id' => $id, 'price' => $price, 'qty' => $qty );
			}
		}

		if ( empty( $products_sanitized ) ) {
			wp_send_json_error( array( 'message' => __( 'Veuillez sélectionner au moins un produit.', 'divi-quote-builder' ) ) );
		}

		$all_products = divi_quote_builder_get_products();
		$products_by_id = array();
		foreach ( $all_products as $p ) {
			$products_by_id[ $p['id'] ] = $p;
		}

		$data = array(
			'products'        => $products_sanitized,
			'total'           => $total,
			'project_type'    => $project_type,
			'timeline'        => $timeline,
			'budget_range'    => $budget_range,
			'project_details' => $project_details,
			'name'            => $name,
			'company'         => $company,
			'email'           => $email,
			'phone'           => $phone,
			'message'         => $message,
		);

		do_action( 'divi_quote_builder_before_send', $data );

		$admin_email = get_option( 'admin_email' );
		$subject = sprintf(
			/* translators: %s: site name */
			__( '[%s] Nouvelle demande de devis', 'divi-quote-builder' ),
			get_bloginfo( 'name' )
		);

		$body = $this->build_email_body( $data, $products_by_id );

		$headers = array( 'Content-Type: text/html; charset=UTF-8' );
		if ( $email ) {
			$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
		}

		$sent = wp_mail( $admin_email, $subject, $body, $headers );

		do_action( 'divi_quote_builder_after_send', $data, $sent );

		if ( ! $sent ) {
			wp_send_json_error( array( 'message' => __( 'L\'envoi a échoué. Veuillez réessayer ou nous contacter par un autre moyen.', 'divi-quote-builder' ) ) );
		}

		wp_send_json_success( array( 'message' => __( 'Demande envoyée avec succès.', 'divi-quote-builder' ) ) );
	}

	/**
	 * Construit le corps de l'email (HTML).
	 *
	 * @param array $data            Données du formulaire.
	 * @param array $products_by_id  Produits par id (label, etc.).
	 * @return string
	 */
	private function build_email_body( $data, $products_by_id ) {
		$lines = array(
			'<h2>' . esc_html__( 'Détail de la demande de devis', 'divi-quote-builder' ) . '</h2>',
			'<p><strong>' . esc_html__( 'Total estimé :', 'divi-quote-builder' ) . '</strong> ' . number_format( (float) $data['total'], 2, ',', ' ' ) . ' €</p>',
		);
		if ( ! empty( $data['project_type'] ) ) {
			$lines[] = '<h3>' . esc_html__( 'Type de projet', 'divi-quote-builder' ) . '</h3><p>' . esc_html( $data['project_type'] ) . '</p>';
		}
		$lines[] = '<h3>' . esc_html__( 'Produits demandés', 'divi-quote-builder' ) . '</h3><ul>';
		foreach ( $data['products'] as $p ) {
			$label = isset( $products_by_id[ $p['id'] ]['label'] ) ? $products_by_id[ $p['id'] ]['label'] : $p['id'];
			$line  = esc_html( $label ) . ' × ' . (int) $p['qty'] . ' = ' . number_format( (float) ( $p['price'] * $p['qty'] ), 2, ',', ' ' ) . ' €';
			$lines[] = '<li>' . $line . '</li>';
		}
		$lines[] = '</ul>';
		if ( ! empty( $data['timeline'] ) ) {
			$lines[] = '<h3>' . esc_html__( 'Délai', 'divi-quote-builder' ) . '</h3><p>' . esc_html( $data['timeline'] ) . '</p>';
		}
		if ( ! empty( $data['budget_range'] ) ) {
			$lines[] = '<h3>' . esc_html__( 'Budget estimé', 'divi-quote-builder' ) . '</h3><p>' . number_format( (float) $data['budget_range'], 0, ',', ' ' ) . ' €</p>';
		}
		if ( ! empty( $data['project_details'] ) ) {
			$lines[] = '<h3>' . esc_html__( 'Détails du projet', 'divi-quote-builder' ) . '</h3><p>' . nl2br( esc_html( $data['project_details'] ) ) . '</p>';
		}
		if ( ! empty( $data['name'] ) || ! empty( $data['email'] ) || ! empty( $data['phone'] ) || ! empty( $data['company'] ) ) {
			$lines[] = '<h3>' . esc_html__( 'Coordonnées', 'divi-quote-builder' ) . '</h3><ul>';
			if ( ! empty( $data['name'] ) ) {
				$lines[] = '<li><strong>' . esc_html__( 'Nom :', 'divi-quote-builder' ) . '</strong> ' . esc_html( $data['name'] ) . '</li>';
			}
			if ( ! empty( $data['company'] ) ) {
				$lines[] = '<li><strong>' . esc_html__( 'Entreprise :', 'divi-quote-builder' ) . '</strong> ' . esc_html( $data['company'] ) . '</li>';
			}
			if ( ! empty( $data['email'] ) ) {
				$lines[] = '<li><strong>' . esc_html__( 'Email :', 'divi-quote-builder' ) . '</strong> ' . esc_html( $data['email'] ) . '</li>';
			}
			if ( ! empty( $data['phone'] ) ) {
				$lines[] = '<li><strong>' . esc_html__( 'Téléphone :', 'divi-quote-builder' ) . '</strong> ' . esc_html( $data['phone'] ) . '</li>';
			}
			$lines[] = '</ul>';
		}
		if ( ! empty( $data['message'] ) ) {
			$lines[] = '<h3>' . esc_html__( 'Message', 'divi-quote-builder' ) . '</h3><p>' . nl2br( esc_html( $data['message'] ) ) . '</p>';
		}
		return '<html><body>' . implode( "\n", $lines ) . '</body></html>';
	}
}
