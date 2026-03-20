<?php
/**
 * Module Divi : Formulaire de devis conditionnel.
 *
 * @package Divi_Quote_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Divi_Quote_Builder_QuoteForm extends ET_Builder_Module {

	public $slug       = 'divi_quote_builder_form';
	public $vb_support = 'partial';

	public function init() {
		$this->name            = esc_html__( 'Formulaire de devis', 'divi-quote-builder' );
		$this->plural           = esc_html__( 'Formulaires de devis', 'divi-quote-builder' );
		$this->icon             = 'q';
		$this->main_css_element = '%%order_class%%';
	}

	public function get_fields() {
		return array(
			'form_title' => array(
				'label'           => esc_html__( 'Titre du formulaire', 'divi-quote-builder' ),
				'type'            => 'text',
				'option_category' => 'configuration',
				'default'         => __( 'Demande de devis', 'divi-quote-builder' ),
				'toggle_slug'     => 'main_content',
			),
			'show_step_project_type' => array(
				'label'           => esc_html__( 'Étape « Votre besoin » (types de projet)', 'divi-quote-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array( 'off' => __( 'Non', 'divi-quote-builder' ), 'on' => __( 'Oui', 'divi-quote-builder' ) ),
				'default'         => 'on',
				'toggle_slug'     => 'steps',
			),
			'show_step_details' => array(
				'label'           => esc_html__( 'Étape « Détails du projet » (textarea)', 'divi-quote-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array( 'off' => __( 'Non', 'divi-quote-builder' ), 'on' => __( 'Oui', 'divi-quote-builder' ) ),
				'default'         => 'on',
				'toggle_slug'     => 'steps',
			),
			'show_step_timeline_budget' => array(
				'label'           => esc_html__( 'Étape « Délai & budget »', 'divi-quote-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array( 'off' => __( 'Non', 'divi-quote-builder' ), 'on' => __( 'Oui', 'divi-quote-builder' ) ),
				'default'         => 'on',
				'toggle_slug'     => 'steps',
			),
			'show_budget_slider' => array(
				'label'           => esc_html__( 'Curseur budget dans l\'étape Délai & budget', 'divi-quote-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array( 'off' => __( 'Non', 'divi-quote-builder' ), 'on' => __( 'Oui', 'divi-quote-builder' ) ),
				'default'         => 'on',
				'toggle_slug'     => 'steps',
				'show_if'         => array( 'show_step_timeline_budget' => 'on' ),
			),
			'budget_min' => array(
				'label'           => esc_html__( 'Budget min (€)', 'divi-quote-builder' ),
				'type'            => 'range',
				'option_category' => 'configuration',
				'range_settings'  => array( 'min' => 500, 'max' => 5000, 'step' => 500 ),
				'default'         => 1000,
				'toggle_slug'     => 'steps',
				'show_if'         => array( 'show_step_timeline_budget' => 'on', 'show_budget_slider' => 'on' ),
			),
			'budget_max' => array(
				'label'           => esc_html__( 'Budget max (€)', 'divi-quote-builder' ),
				'type'            => 'range',
				'option_category' => 'configuration',
				'range_settings'  => array( 'min' => 5000, 'max' => 50000, 'step' => 1000 ),
				'default'         => 20000,
				'toggle_slug'     => 'steps',
				'show_if'         => array( 'show_step_timeline_budget' => 'on', 'show_budget_slider' => 'on' ),
			),
			'budget_step' => array(
				'label'           => esc_html__( 'Pas du curseur budget (€)', 'divi-quote-builder' ),
				'type'            => 'range',
				'option_category' => 'configuration',
				'range_settings'  => array( 'min' => 100, 'max' => 2000, 'step' => 100 ),
				'default'         => 500,
				'toggle_slug'     => 'steps',
				'show_if'         => array( 'show_step_timeline_budget' => 'on', 'show_budget_slider' => 'on' ),
			),
			'show_contact_step' => array(
				'label'           => esc_html__( 'Afficher l\'étape coordonnées', 'divi-quote-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array( 'off' => __( 'Non', 'divi-quote-builder' ), 'on' => __( 'Oui', 'divi-quote-builder' ) ),
				'default'         => 'on',
				'toggle_slug'     => 'main_content',
			),
			'show_message_field' => array(
				'label'           => esc_html__( 'Afficher le champ message', 'divi-quote-builder' ),
				'type'            => 'yes_no_button',
				'option_category' => 'configuration',
				'options'         => array( 'off' => __( 'Non', 'divi-quote-builder' ), 'on' => __( 'Oui', 'divi-quote-builder' ) ),
				'default'         => 'on',
				'toggle_slug'     => 'main_content',
			),
			'btn_next_label' => array(
				'label'           => esc_html__( 'Libellé bouton Suivant', 'divi-quote-builder' ),
				'type'            => 'text',
				'option_category' => 'configuration',
				'default'         => __( 'Suivant', 'divi-quote-builder' ),
				'toggle_slug'     => 'buttons',
			),
			'btn_prev_label' => array(
				'label'           => esc_html__( 'Libellé bouton Précédent', 'divi-quote-builder' ),
				'type'            => 'text',
				'option_category' => 'configuration',
				'default'         => __( 'Précédent', 'divi-quote-builder' ),
				'toggle_slug'     => 'buttons',
			),
			'btn_submit_label' => array(
				'label'           => esc_html__( 'Libellé bouton Envoyer', 'divi-quote-builder' ),
				'type'            => 'text',
				'option_category' => 'configuration',
				'default'         => __( 'Envoyer ma demande', 'divi-quote-builder' ),
				'toggle_slug'     => 'buttons',
			),
			'success_message' => array(
				'label'           => esc_html__( 'Message de succès', 'divi-quote-builder' ),
				'type'            => 'textarea',
				'option_category' => 'configuration',
				'default'         => __( 'Votre demande de devis a bien été envoyée. Nous vous recontacterons rapidement.', 'divi-quote-builder' ),
				'toggle_slug'     => 'messages',
			),
			'error_message' => array(
				'label'           => esc_html__( 'Message d\'erreur', 'divi-quote-builder' ),
				'type'            => 'text',
				'option_category' => 'configuration',
				'default'         => __( 'Une erreur est survenue. Veuillez réessayer.', 'divi-quote-builder' ),
				'toggle_slug'     => 'messages',
			),
		);
	}

	public function get_advanced_fields_config() {
		return array(
			'borders'        => array(
				'default' => array(
					'css' => array(
						'main' => array(
							'border_radii'  => '%%order_class%%',
							'border_styles' => '%%order_class%%',
						),
					),
				),
			),
			'box_shadow'     => array(
				'default' => array(
					'css' => array(
						'main' => '%%order_class%%',
					),
				),
			),
			'margin_padding' => array(
				'css' => array(
					'main' => '%%order_class%%',
				),
			),
			'fonts'          => array(
				'title'   => array(
					'label'      => esc_html__( 'Titre du formulaire', 'divi-quote-builder' ),
					'css'        => array(
						'main' => '%%order_class%% .dqb-form-title',
					),
					'font_size'  => array( 'default' => '26px' ),
					'line_height' => array( 'default' => '1.2em' ),
				),
				'body'    => array(
					'label'      => esc_html__( 'Texte / labels', 'divi-quote-builder' ),
					'css'        => array(
						'main' => '%%order_class%% .dqb-form label, %%order_class%% .dqb-product-label, %%order_class%% .dqb-step-title',
					),
					'font_size'  => array( 'default' => '14px' ),
				),
				'buttons' => array(
					'label'      => esc_html__( 'Boutons', 'divi-quote-builder' ),
					'css'        => array(
						'main' => '%%order_class%% .dqb-btn',
					),
					'font_size'  => array( 'default' => '14px' ),
				),
			),
			'button'         => array(
				'submit' => array(
					'label' => esc_html__( 'Bouton Envoyer', 'divi-quote-builder' ),
					'css'   => array(
						'main' => '%%order_class%% .dqb-btn-submit',
					),
				),
				'next'   => array(
					'label' => esc_html__( 'Bouton Suivant', 'divi-quote-builder' ),
					'css'   => array(
						'main' => '%%order_class%% .dqb-btn-next',
					),
				),
			),
		);
	}

	public function get_settings_modal_toggles() {
		$toggles = parent::get_settings_modal_toggles();
		$toggles['general']['toggles']['main_content'] = array( 'title' => esc_html__( 'Contenu', 'divi-quote-builder' ) );
		$toggles['general']['toggles']['steps']        = array( 'title' => esc_html__( 'Étapes', 'divi-quote-builder' ) );
		$toggles['general']['toggles']['buttons']       = array( 'title' => esc_html__( 'Boutons', 'divi-quote-builder' ) );
		$toggles['general']['toggles']['messages']     = array( 'title' => esc_html__( 'Messages', 'divi-quote-builder' ) );
		return $toggles;
	}

	/**
	 * Rendu du formulaire de devis (multi-étapes avec barre de progression).
	 *
	 * @param array  $unprocessed_props Props non traités.
	 * @param string $content Contenu (inner modules).
	 * @param string $render_slug Slug de rendu.
	 * @return string
	 */
	public function render( $unprocessed_props, $content = null, $render_slug = '' ) {
		$form_title               = isset( $this->props['form_title'] ) ? $this->props['form_title'] : __( 'Demande de devis', 'divi-quote-builder' );
		$show_step_project_type   = $this->props['show_step_project_type'] === 'on';
		$show_step_details        = $this->props['show_step_details'] === 'on';
		$show_step_timeline       = $this->props['show_step_timeline_budget'] === 'on';
		$show_budget_slider       = ! empty( $this->props['show_budget_slider'] ) && $this->props['show_budget_slider'] === 'on';
		$budget_min               = isset( $this->props['budget_min'] ) ? (int) $this->props['budget_min'] : 1000;
		$budget_max               = isset( $this->props['budget_max'] ) ? (int) $this->props['budget_max'] : 20000;
		$budget_step              = isset( $this->props['budget_step'] ) ? (int) $this->props['budget_step'] : 500;
		$show_contact_step        = $this->props['show_contact_step'] === 'on';
		$show_message             = $this->props['show_message_field'] === 'on';
		$btn_next                 = isset( $this->props['btn_next_label'] ) ? $this->props['btn_next_label'] : __( 'Suivant', 'divi-quote-builder' );
		$btn_prev                 = isset( $this->props['btn_prev_label'] ) ? $this->props['btn_prev_label'] : __( 'Précédent', 'divi-quote-builder' );
		$btn_submit               = isset( $this->props['btn_submit_label'] ) ? $this->props['btn_submit_label'] : __( 'Envoyer ma demande', 'divi-quote-builder' );
		$success_message          = isset( $this->props['success_message'] ) ? $this->props['success_message'] : __( 'Votre demande de devis a bien été envoyée.', 'divi-quote-builder' );
		$error_message            = isset( $this->props['error_message'] ) ? $this->props['error_message'] : __( 'Une erreur est survenue.', 'divi-quote-builder' );

		$project_types = divi_quote_builder_get_project_types();
		$timeline_opts = divi_quote_builder_get_timeline_options();
		$products      = divi_quote_builder_get_products();
		$form_id       = 'dqb-form-' . ( $render_slug ? sanitize_key( $render_slug ) : uniqid() );

		$steps = array();
		if ( $show_step_project_type && ! empty( $project_types ) ) {
			$steps[] = 'type';
		}
		$steps[] = 'products';
		if ( $show_step_details ) {
			$steps[] = 'details';
		}
		if ( $show_step_timeline && ! empty( $timeline_opts ) ) {
			$steps[] = 'timeline';
		}
		if ( $show_contact_step ) {
			$steps[] = 'contact';
		} else {
			$steps[] = 'contact';
		}

		$step_labels = array(
			'type'     => __( 'Votre besoin', 'divi-quote-builder' ),
			'products' => __( 'Fonctionnalités', 'divi-quote-builder' ),
			'details'  => __( 'Détails du projet', 'divi-quote-builder' ),
			'timeline' => __( 'Délai & budget', 'divi-quote-builder' ),
			'contact'  => __( 'Coordonnées', 'divi-quote-builder' ),
		);

		ob_start();
		?>
		<div class="divi-quote-builder-form" id="<?php echo esc_attr( $form_id ); ?>" data-steps="<?php echo esc_attr( implode( ',', $steps ) ); ?>" data-show-contact="<?php echo $show_contact_step ? '1' : '0'; ?>" data-show-message="<?php echo $show_message ? '1' : '0'; ?>" data-budget-min="<?php echo (int) $budget_min; ?>" data-budget-max="<?php echo (int) $budget_max; ?>" data-budget-step="<?php echo (int) $budget_step; ?>" data-show-budget-slider="<?php echo $show_budget_slider ? '1' : '0'; ?>">
			<?php if ( $form_title ) : ?>
				<h2 class="dqb-form-title"><?php echo esc_html( $form_title ); ?></h2>
			<?php endif; ?>

			<div class="dqb-progress-wrap">
				<div class="dqb-progress-steps">
					<?php foreach ( $steps as $i => $step_id ) : ?>
						<div class="dqb-progress-step" data-step-index="<?php echo (int) $i; ?>" data-step-id="<?php echo esc_attr( $step_id ); ?>">
							<div class="dqb-progress-circle"><?php echo (int) ( $i + 1 ); ?></div>
							<span class="dqb-progress-label"><?php echo esc_html( isset( $step_labels[ $step_id ] ) ? $step_labels[ $step_id ] : $step_id ); ?></span>
						</div>
					<?php endforeach; ?>
				</div>
				<div class="dqb-progress-bar-bg">
					<div class="dqb-progress-bar-fill" style="width: 0%;" data-progress-width="0"></div>
				</div>
			</div>

			<div class="dqb-messages" aria-live="polite">
				<div class="dqb-success-message" data-message="<?php echo esc_attr( $success_message ); ?>" hidden></div>
				<div class="dqb-error-message" data-message="<?php echo esc_attr( $error_message ); ?>" hidden></div>
			</div>

			<form class="dqb-form" method="post" action="" novalidate>
				<?php wp_nonce_field( 'divi_quote_builder_submit', 'dqb_nonce' ); ?>

				<?php
				$step_index = 0;

				if ( $show_step_project_type && ! empty( $project_types ) ) :
					$first_visible = $step_index === 0;
					?>
				<fieldset class="dqb-step dqb-step-type" data-step="type" data-step-index="<?php echo (int) $step_index; ?>" <?php echo $first_visible ? '' : 'hidden'; ?>>
					<legend class="dqb-step-title"><?php esc_html_e( 'Votre besoin', 'divi-quote-builder' ); ?></legend>
					<p class="dqb-step-desc"><?php esc_html_e( 'Quel est votre objectif principal ?', 'divi-quote-builder' ); ?></p>
					<div class="dqb-cards-grid dqb-cards-radio">
						<?php foreach ( $project_types as $pt ) : ?>
							<label class="dqb-selection-card">
								<input type="radio" name="dqb_project_type" value="<?php echo esc_attr( $pt['id'] ); ?>" class="dqb-project-type-radio" data-category="<?php echo esc_attr( $pt['id'] ); ?>" />
								<span class="dqb-card-content">
									<span class="dqb-card-label"><?php echo esc_html( $pt['label'] ); ?></span>
									<?php if ( ! empty( $pt['description'] ) ) : ?>
										<span class="dqb-card-desc"><?php echo esc_html( $pt['description'] ); ?></span>
									<?php endif; ?>
								</span>
								<span class="dqb-card-check"></span>
							</label>
						<?php endforeach; ?>
					</div>
					<div class="dqb-step-footer">
						<button type="button" class="dqb-btn dqb-btn-next"><?php echo esc_html( $btn_next ); ?></button>
					</div>
				</fieldset>
					<?php
					$step_index++;
				endif;
				?>

				<?php $products_first = ( $step_index === 0 ); ?>
				<fieldset class="dqb-step dqb-step-products" data-step="products" data-step-index="<?php echo (int) $step_index; ?>" <?php echo $products_first ? '' : 'hidden'; ?>>
					<legend class="dqb-step-title"><?php esc_html_e( 'Fonctionnalités', 'divi-quote-builder' ); ?></legend>
					<p class="dqb-step-desc"><?php esc_html_e( 'De quelles options avez-vous besoin ?', 'divi-quote-builder' ); ?></p>
					<div class="dqb-products-grid">
						<?php
						foreach ( $products as $product ) {
							$pid   = esc_attr( $product['id'] );
							$price = number_format( (float) $product['price'], 2, ',', ' ' );
							$cat   = esc_attr( $product['category'] );
							?>
							<label class="dqb-product-card dqb-selection-card" data-category="<?php echo $cat; ?>">
								<input type="checkbox" name="dqb_products[]" value="<?php echo $pid; ?>" class="dqb-product-checkbox" data-price="<?php echo esc_attr( $product['price'] ); ?>" data-product-id="<?php echo $pid; ?>" data-category="<?php echo $cat; ?>" />
								<?php if ( ! empty( $product['image'] ) ) : ?>
									<span class="dqb-product-image"><img src="<?php echo esc_url( $product['image'] ); ?>" alt="" loading="lazy" /></span>
								<?php endif; ?>
								<span class="dqb-product-label"><?php echo esc_html( $product['label'] ); ?></span>
								<?php if ( ! empty( $product['description'] ) ) : ?>
									<span class="dqb-product-desc"><?php echo esc_html( $product['description'] ); ?></span>
								<?php endif; ?>
								<span class="dqb-product-price"><?php echo esc_html( $price ); ?> €</span>
								<span class="dqb-product-qty-wrap" style="display:none;">
									<input type="number" name="dqb_qty_<?php echo $pid; ?>" value="1" min="1" class="dqb-product-qty" data-product-id="<?php echo $pid; ?>" />
								</span>
								<span class="dqb-card-check"></span>
							</label>
							<?php
						}
						?>
					</div>
					<?php if ( empty( $products ) ) : ?>
						<p class="dqb-no-products"><?php esc_html_e( 'Aucun produit configuré. Ajoutez des produits dans Réglages > Produits du devis.', 'divi-quote-builder' ); ?></p>
					<?php endif; ?>
					<div class="dqb-step-footer">
						<span class="dqb-total-label"><?php esc_html_e( 'Total :', 'divi-quote-builder' ); ?></span>
						<strong class="dqb-total-value" data-total="0">0,00 €</strong>
						<button type="button" class="dqb-btn dqb-btn-prev"><?php echo esc_html( $btn_prev ); ?></button>
						<button type="button" class="dqb-btn dqb-btn-next"><?php echo esc_html( $btn_next ); ?></button>
					</div>
				</fieldset>
				<?php $step_index++; ?>

				<?php if ( $show_step_details ) : ?>
				<fieldset class="dqb-step dqb-step-details" data-step="details" data-step-index="<?php echo (int) $step_index; ?>" hidden>
					<legend class="dqb-step-title"><?php esc_html_e( 'Détails du projet', 'divi-quote-builder' ); ?></legend>
					<p class="dqb-step-desc"><?php esc_html_e( 'Dites-nous en plus sur votre besoin (optionnel).', 'divi-quote-builder' ); ?></p>
					<p class="dqb-field">
						<label for="<?php echo esc_attr( $form_id ); ?>-project-details"><?php esc_html_e( 'Description détaillée', 'divi-quote-builder' ); ?></label>
						<textarea id="<?php echo esc_attr( $form_id ); ?>-project-details" name="dqb_project_details" rows="5" placeholder="<?php esc_attr_e( 'Décrivez votre projet ici...', 'divi-quote-builder' ); ?>"></textarea>
					</p>
					<div class="dqb-step-footer">
						<button type="button" class="dqb-btn dqb-btn-prev"><?php echo esc_html( $btn_prev ); ?></button>
						<button type="button" class="dqb-btn dqb-btn-next"><?php echo esc_html( $btn_next ); ?></button>
					</div>
				</fieldset>
				<?php $step_index++; endif; ?>

				<?php if ( $show_step_timeline && ! empty( $timeline_opts ) ) : ?>
				<fieldset class="dqb-step dqb-step-timeline" data-step="timeline" data-step-index="<?php echo (int) $step_index; ?>" hidden>
					<legend class="dqb-step-title"><?php esc_html_e( 'Délai & budget', 'divi-quote-builder' ); ?></legend>
					<p class="dqb-step-desc"><?php esc_html_e( 'Quelles sont vos contraintes ?', 'divi-quote-builder' ); ?></p>
					<div class="dqb-timeline-options">
						<h3 class="dqb-subtitle"><?php esc_html_e( 'Délai de réalisation', 'divi-quote-builder' ); ?></h3>
						<div class="dqb-cards-grid dqb-cards-radio">
							<?php foreach ( $timeline_opts as $ti => $to ) : ?>
								<label class="dqb-selection-card">
									<input type="radio" name="dqb_timeline" value="<?php echo esc_attr( $to['id'] ); ?>" class="dqb-timeline-radio" <?php echo $ti === 0 ? 'checked' : ''; ?> />
									<span class="dqb-card-content">
										<span class="dqb-card-label"><?php echo esc_html( $to['label'] ); ?></span>
										<?php if ( ! empty( $to['description'] ) ) : ?>
											<span class="dqb-card-desc"><?php echo esc_html( $to['description'] ); ?></span>
										<?php endif; ?>
									</span>
									<span class="dqb-card-check"></span>
								</label>
							<?php endforeach; ?>
						</div>
					</div>
					<?php if ( $show_budget_slider ) : ?>
					<div class="dqb-budget-slider-wrap">
						<h3 class="dqb-subtitle"><?php esc_html_e( 'Budget estimé', 'divi-quote-builder' ); ?></h3>
						<div class="dqb-budget-slider">
							<input type="range" name="dqb_budget_range" class="dqb-budget-range" min="<?php echo (int) $budget_min; ?>" max="<?php echo (int) $budget_max; ?>" step="<?php echo (int) $budget_step; ?>" value="<?php echo (int) $budget_min; ?>" />
							<output class="dqb-budget-value" data-value="<?php echo (int) $budget_min; ?>"><?php echo number_format( $budget_min, 0, ',', ' ' ); ?> €</output>
						</div>
					</div>
					<?php endif; ?>
					<div class="dqb-step-footer">
						<button type="button" class="dqb-btn dqb-btn-prev"><?php echo esc_html( $btn_prev ); ?></button>
						<button type="button" class="dqb-btn dqb-btn-next"><?php echo esc_html( $btn_next ); ?></button>
					</div>
				</fieldset>
				<?php $step_index++; endif; ?>

				<fieldset class="dqb-step dqb-step-contact" data-step="contact" data-step-index="<?php echo (int) $step_index; ?>" hidden>
					<legend class="dqb-step-title"><?php esc_html_e( 'Vos coordonnées', 'divi-quote-builder' ); ?></legend>
					<?php if ( $show_contact_step ) : ?>
					<p class="dqb-step-desc"><?php esc_html_e( 'Pour qui préparons-nous ce devis ?', 'divi-quote-builder' ); ?></p>
					<p class="dqb-field">
						<label for="<?php echo esc_attr( $form_id ); ?>-name"><?php esc_html_e( 'Nom', 'divi-quote-builder' ); ?> <span class="required">*</span></label>
						<input type="text" id="<?php echo esc_attr( $form_id ); ?>-name" name="dqb_name" />
					</p>
					<p class="dqb-field">
						<label for="<?php echo esc_attr( $form_id ); ?>-company"><?php esc_html_e( 'Entreprise (optionnel)', 'divi-quote-builder' ); ?></label>
						<input type="text" id="<?php echo esc_attr( $form_id ); ?>-company" name="dqb_company" />
					</p>
					<p class="dqb-field">
						<label for="<?php echo esc_attr( $form_id ); ?>-email"><?php esc_html_e( 'Email', 'divi-quote-builder' ); ?> <span class="required">*</span></label>
						<input type="email" id="<?php echo esc_attr( $form_id ); ?>-email" name="dqb_email" />
					</p>
					<p class="dqb-field">
						<label for="<?php echo esc_attr( $form_id ); ?>-phone"><?php esc_html_e( 'Téléphone', 'divi-quote-builder' ); ?></label>
						<input type="tel" id="<?php echo esc_attr( $form_id ); ?>-phone" name="dqb_phone" />
					</p>
					<?php if ( $show_message ) : ?>
					<p class="dqb-field">
						<label for="<?php echo esc_attr( $form_id ); ?>-message"><?php esc_html_e( 'Message', 'divi-quote-builder' ); ?></label>
						<textarea id="<?php echo esc_attr( $form_id ); ?>-message" name="dqb_message" rows="4"></textarea>
					</p>
					<?php endif; ?>
					<?php endif; ?>
					<div class="dqb-step-footer<?php echo $show_contact_step ? '' : ' dqb-step-footer-only'; ?>">
						<button type="button" class="dqb-btn dqb-btn-prev"><?php echo esc_html( $btn_prev ); ?></button>
						<button type="submit" class="dqb-btn dqb-btn-submit"><?php echo esc_html( $btn_submit ); ?></button>
					</div>
				</fieldset>
			</form>

			<div class="dqb-summary-block" hidden aria-live="polite">
				<div class="dqb-summary-head">
					<h3 class="dqb-summary-title"><?php esc_html_e( 'Demande envoyée', 'divi-quote-builder' ); ?></h3>
					<p class="dqb-summary-intro"></p>
				</div>
				<div class="dqb-summary-body"></div>
				<div class="dqb-summary-actions">
					<button type="button" class="dqb-btn dqb-btn-reset"><?php esc_html_e( 'Nouvelle demande', 'divi-quote-builder' ); ?></button>
					<button type="button" class="dqb-btn dqb-btn-pdf" disabled><?php esc_html_e( 'Exporter PDF', 'divi-quote-builder' ); ?></button>
				</div>
			</div>
		</div>
		<?php
		$output = ob_get_clean();
		return $this->_render_module_wrapper( $output, $render_slug );
	}
}

new Divi_Quote_Builder_QuoteForm();
