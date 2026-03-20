<?php
/**
 * Admin - Page d'options des produits du devis.
 *
 * @package Divi_Quote_Builder
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class Divi_Quote_Builder_Admin_Products
 */
class Divi_Quote_Builder_Admin_Products {

	const OPTION_NAME         = 'divi_quote_builder_products';
	const PROJECT_TYPES_OPTION = 'divi_quote_builder_project_types';
	const TIMELINE_OPTION     = 'divi_quote_builder_timeline_options';
	const PAGE_SLUG           = 'divi-quote-builder-products';

	/**
	 * Initialise les hooks admin.
	 */
	public function __construct() {
		add_action( 'admin_menu', array( $this, 'add_menu_page' ) );
		add_action( 'admin_init', array( $this, 'register_settings' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'wp_ajax_divi_quote_builder_save_products', array( $this, 'ajax_save_products' ) );
	}

	/**
	 * Ajoute la page sous Réglages.
	 */
	public function add_menu_page() {
		add_options_page(
			__( 'Produits du devis', 'divi-quote-builder' ),
			__( 'Produits du devis', 'divi-quote-builder' ),
			'manage_options',
			self::PAGE_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Enregistre les options (produits, types de projet, options de délai).
	 */
	public function register_settings() {
		register_setting(
			'divi_quote_builder_settings',
			self::OPTION_NAME,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_products' ),
			)
		);
		register_setting(
			'divi_quote_builder_settings',
			self::PROJECT_TYPES_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_project_types' ),
			)
		);
		register_setting(
			'divi_quote_builder_settings',
			self::TIMELINE_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => array( $this, 'sanitize_timeline_options' ),
			)
		);
	}

	/**
	 * Sanitize les types de projet.
	 *
	 * @param mixed $input Données envoyées.
	 * @return array
	 */
	public function sanitize_project_types( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}
		$out = array();
		foreach ( $input as $i => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$label = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';
			if ( $label === '' ) {
				continue;
			}
			$out[] = array(
				'id'          => isset( $row['id'] ) ? sanitize_key( (string) $row['id'] ) : 'type-' . $i,
				'label'       => $label,
				'description' => isset( $row['description'] ) ? sanitize_textarea_field( $row['description'] ) : '',
			);
		}
		return $out;
	}

	/**
	 * Sanitize les options de délai.
	 *
	 * @param mixed $input Données envoyées.
	 * @return array
	 */
	public function sanitize_timeline_options( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}
		$out = array();
		foreach ( $input as $i => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$label = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';
			if ( $label === '' ) {
				continue;
			}
			$out[] = array(
				'id'          => isset( $row['id'] ) ? sanitize_key( (string) $row['id'] ) : 'timeline-' . $i,
				'label'       => $label,
				'description' => isset( $row['description'] ) ? sanitize_textarea_field( $row['description'] ) : '',
			);
		}
		return $out;
	}

	/**
	 * Sanitize les produits envoyés par le formulaire.
	 *
	 * @param mixed $input Données envoyées.
	 * @return array
	 */
	public function sanitize_products( $input ) {
		if ( ! is_array( $input ) ) {
			return array();
		}
		$out = array();
		foreach ( $input as $i => $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$label = isset( $row['label'] ) ? sanitize_text_field( $row['label'] ) : '';
			if ( $label === '' ) {
				continue;
			}
			$out[] = array(
				'id'          => isset( $row['id'] ) ? sanitize_key( (string) $row['id'] ) : 'product-' . $i,
				'label'       => $label,
				'description' => isset( $row['description'] ) ? sanitize_textarea_field( $row['description'] ) : '',
				'price'       => isset( $row['price'] ) ? floatval( $row['price'] ) : 0.0,
				'image'       => isset( $row['image'] ) ? esc_url_raw( $row['image'] ) : '',
				'category'    => isset( $row['category'] ) ? sanitize_text_field( $row['category'] ) : '',
			);
		}
		return $out;
	}

	/**
	 * Enqueue scripts et styles sur la page des produits.
	 *
	 * @param string $hook_suffix Hook de la page courante.
	 */
	public function enqueue_scripts( $hook_suffix ) {
		if ( 'settings_page_' . self::PAGE_SLUG !== $hook_suffix ) {
			return;
		}
		wp_enqueue_media();
		wp_enqueue_style(
			'divi-quote-builder-admin',
			DIVI_QUOTE_BUILDER_URL . 'assets/css/admin-products.css',
			array(),
			DIVI_QUOTE_BUILDER_VERSION
		);
		wp_enqueue_script(
			'divi-quote-builder-admin',
			DIVI_QUOTE_BUILDER_URL . 'assets/js/admin-products.js',
			array( 'jquery' ),
			DIVI_QUOTE_BUILDER_VERSION,
			true
		);
		wp_localize_script(
			'divi-quote-builder-admin',
			'diviQuoteBuilderAdmin',
			array(
				'nonce' => wp_create_nonce( 'divi_quote_builder_admin' ),
			)
		);
	}

	/**
	 * Rendu de la page d'options.
	 */
	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$products      = get_option( self::OPTION_NAME, array() );
		$project_types = get_option( self::PROJECT_TYPES_OPTION, array() );
		$timeline_opts = get_option( self::TIMELINE_OPTION, array() );
		if ( ! is_array( $products ) ) {
			$products = array();
		}
		if ( ! is_array( $project_types ) ) {
			$project_types = array();
		}
		if ( ! is_array( $timeline_opts ) ) {
			$timeline_opts = array();
		}
		?>
		<div class="wrap divi-quote-builder-admin">
			<h1><?php esc_html_e( 'Produits du devis', 'divi-quote-builder' ); ?></h1>
			<p><?php esc_html_e( 'Définissez les types de projet (étape « Votre besoin »), les options de délai, et les produits/addons (label, visuel, prix, catégorie). La catégorie des produits doit correspondre à l’id d’un type de projet ou être « general ».', 'divi-quote-builder' ); ?></p>

			<form method="post" action="options.php" id="divi-quote-builder-products-form">
				<?php wp_nonce_field( 'divi_quote_builder_save_products', 'divi_quote_builder_products_nonce' ); ?>
				<?php settings_fields( 'divi_quote_builder_settings' ); ?>

				<h2 class="title"><?php esc_html_e( 'Types de projet', 'divi-quote-builder' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Si vous ajoutez au moins un type, il sera affiché en première étape (choix unique). Les produits seront filtrés par catégorie.', 'divi-quote-builder' ); ?></p>
				<div id="divi-quote-builder-project-types-list" class="dqb-repeater-list">
					<?php foreach ( $project_types as $idx => $pt ) : ?>
						<div class="dqb-repeater-row" data-index="<?php echo esc_attr( $idx ); ?>">
							<input type="text" name="<?php echo esc_attr( self::PROJECT_TYPES_OPTION ); ?>[<?php echo esc_attr( $idx ); ?>][id]" value="<?php echo esc_attr( isset( $pt['id'] ) ? $pt['id'] : '' ); ?>" placeholder="<?php esc_attr_e( 'id (ex: website)', 'divi-quote-builder' ); ?>" class="small-text" />
							<input type="text" name="<?php echo esc_attr( self::PROJECT_TYPES_OPTION ); ?>[<?php echo esc_attr( $idx ); ?>][label]" value="<?php echo esc_attr( isset( $pt['label'] ) ? $pt['label'] : '' ); ?>" placeholder="<?php esc_attr_e( 'Label', 'divi-quote-builder' ); ?>" class="regular-text" />
							<input type="text" name="<?php echo esc_attr( self::PROJECT_TYPES_OPTION ); ?>[<?php echo esc_attr( $idx ); ?>][description]" value="<?php echo esc_attr( isset( $pt['description'] ) ? $pt['description'] : '' ); ?>" placeholder="<?php esc_attr_e( 'Description', 'divi-quote-builder' ); ?>" class="large-text" />
							<button type="button" class="button dqb-remove-row"><?php esc_html_e( 'Supprimer', 'divi-quote-builder' ); ?></button>
						</div>
					<?php endforeach; ?>
				</div>
				<p><button type="button" class="button" id="dqb-add-project-type"><?php esc_html_e( 'Ajouter un type de projet', 'divi-quote-builder' ); ?></button></p>

				<h2 class="title"><?php esc_html_e( 'Options de délai', 'divi-quote-builder' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Ex. Délai standard, Délai urgent. Affichées dans l’étape « Délai & budget » si activée dans le module.', 'divi-quote-builder' ); ?></p>
				<div id="divi-quote-builder-timeline-list" class="dqb-repeater-list">
					<?php foreach ( $timeline_opts as $idx => $to ) : ?>
						<div class="dqb-repeater-row" data-index="<?php echo esc_attr( $idx ); ?>">
							<input type="text" name="<?php echo esc_attr( self::TIMELINE_OPTION ); ?>[<?php echo esc_attr( $idx ); ?>][id]" value="<?php echo esc_attr( isset( $to['id'] ) ? $to['id'] : '' ); ?>" placeholder="<?php esc_attr_e( 'id (ex: standard)', 'divi-quote-builder' ); ?>" class="small-text" />
							<input type="text" name="<?php echo esc_attr( self::TIMELINE_OPTION ); ?>[<?php echo esc_attr( $idx ); ?>][label]" value="<?php echo esc_attr( isset( $to['label'] ) ? $to['label'] : '' ); ?>" placeholder="<?php esc_attr_e( 'Label', 'divi-quote-builder' ); ?>" class="regular-text" />
							<input type="text" name="<?php echo esc_attr( self::TIMELINE_OPTION ); ?>[<?php echo esc_attr( $idx ); ?>][description]" value="<?php echo esc_attr( isset( $to['description'] ) ? $to['description'] : '' ); ?>" placeholder="<?php esc_attr_e( 'Description', 'divi-quote-builder' ); ?>" class="large-text" />
							<button type="button" class="button dqb-remove-row"><?php esc_html_e( 'Supprimer', 'divi-quote-builder' ); ?></button>
						</div>
					<?php endforeach; ?>
				</div>
				<p><button type="button" class="button" id="dqb-add-timeline"><?php esc_html_e( 'Ajouter une option de délai', 'divi-quote-builder' ); ?></button></p>

				<h2 class="title"><?php esc_html_e( 'Produits / Addons', 'divi-quote-builder' ); ?></h2>
				<div id="divi-quote-builder-products-list">
					<?php
					foreach ( $products as $index => $product ) {
						$this->render_product_row( $index, $product );
					}
					?>
				</div>

				<p>
					<button type="button" class="button" id="divi-quote-builder-add-product">
						<?php esc_html_e( 'Ajouter un produit', 'divi-quote-builder' ); ?>
					</button>
				</p>

				<?php submit_button( __( 'Enregistrer les produits', 'divi-quote-builder' ) ); ?>
			</form>
		</div>

		<script type="text/template" id="divi-quote-builder-product-row-tpl">
			<div class="dqb-product-row" data-index="{{INDEX}}">
				<div class="dqb-product-fields">
					<div class="dqb-field dqb-field-image">
						<label><?php esc_html_e( 'Visuel', 'divi-quote-builder' ); ?></label>
						<div class="dqb-image-preview"></div>
						<input type="hidden" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[{{INDEX}}][image]" value="" class="dqb-input-image" />
						<button type="button" class="button dqb-upload-image"><?php esc_html_e( 'Choisir une image', 'divi-quote-builder' ); ?></button>
					</div>
					<div class="dqb-field">
						<label><?php esc_html_e( 'Label', 'divi-quote-builder' ); ?></label>
						<input type="text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[{{INDEX}}][label]" value="" placeholder="<?php esc_attr_e( 'Nom du produit', 'divi-quote-builder' ); ?>" class="regular-text" />
					</div>
					<div class="dqb-field">
						<label><?php esc_html_e( 'Description (optionnel)', 'divi-quote-builder' ); ?></label>
						<textarea name="<?php echo esc_attr( self::OPTION_NAME ); ?>[{{INDEX}}][description]" rows="2" class="large-text" placeholder="<?php esc_attr_e( 'Courte description', 'divi-quote-builder' ); ?>"></textarea>
					</div>
					<div class="dqb-field dqb-field-price">
						<label><?php esc_html_e( 'Prix', 'divi-quote-builder' ); ?></label>
						<input type="number" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[{{INDEX}}][price]" value="" step="0.01" min="0" placeholder="0.00" />
					</div>
					<div class="dqb-field">
						<label><?php esc_html_e( 'Catégorie (optionnel)', 'divi-quote-builder' ); ?></label>
						<input type="text" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[{{INDEX}}][category]" value="" placeholder="<?php esc_attr_e( 'Ex: Standard, Premium', 'divi-quote-builder' ); ?>" class="regular-text" />
					</div>
					<input type="hidden" name="<?php echo esc_attr( self::OPTION_NAME ); ?>[{{INDEX}}][id]" value="" />
				</div>
				<div class="dqb-product-actions">
					<button type="button" class="button dqb-remove-product" aria-label="<?php esc_attr_e( 'Supprimer', 'divi-quote-builder' ); ?>"><?php esc_html_e( 'Supprimer', 'divi-quote-builder' ); ?></button>
				</div>
			</div>
		</script>
		<script type="text/template" id="dqb-project-type-row-tpl">
			<div class="dqb-repeater-row" data-index="{{INDEX}}">
				<input type="text" name="<?php echo esc_attr( self::PROJECT_TYPES_OPTION ); ?>[{{INDEX}}][id]" value="" placeholder="<?php esc_attr_e( 'id (ex: website)', 'divi-quote-builder' ); ?>" class="small-text" />
				<input type="text" name="<?php echo esc_attr( self::PROJECT_TYPES_OPTION ); ?>[{{INDEX}}][label]" value="" placeholder="<?php esc_attr_e( 'Label', 'divi-quote-builder' ); ?>" class="regular-text" />
				<input type="text" name="<?php echo esc_attr( self::PROJECT_TYPES_OPTION ); ?>[{{INDEX}}][description]" value="" placeholder="<?php esc_attr_e( 'Description', 'divi-quote-builder' ); ?>" class="large-text" />
				<button type="button" class="button dqb-remove-row"><?php esc_html_e( 'Supprimer', 'divi-quote-builder' ); ?></button>
			</div>
		</script>
		<script type="text/template" id="dqb-timeline-row-tpl">
			<div class="dqb-repeater-row" data-index="{{INDEX}}">
				<input type="text" name="<?php echo esc_attr( self::TIMELINE_OPTION ); ?>[{{INDEX}}][id]" value="" placeholder="<?php esc_attr_e( 'id (ex: standard)', 'divi-quote-builder' ); ?>" class="small-text" />
				<input type="text" name="<?php echo esc_attr( self::TIMELINE_OPTION ); ?>[{{INDEX}}][label]" value="" placeholder="<?php esc_attr_e( 'Label', 'divi-quote-builder' ); ?>" class="regular-text" />
				<input type="text" name="<?php echo esc_attr( self::TIMELINE_OPTION ); ?>[{{INDEX}}][description]" value="" placeholder="<?php esc_attr_e( 'Description', 'divi-quote-builder' ); ?>" class="large-text" />
				<button type="button" class="button dqb-remove-row"><?php esc_html_e( 'Supprimer', 'divi-quote-builder' ); ?></button>
			</div>
		</script>
		<?php
	}

	/**
	 * Affiche une ligne produit (réel ou template).
	 *
	 * @param int|string $index   Index ou placeholder.
	 * @param array      $product Données du produit.
	 * @param bool       $is_tpl  Si true, utilise des placeholders pour le JS.
	 */
	private function render_product_row( $index, $product, $is_tpl = false ) {
		$id          = isset( $product['id'] ) ? $product['id'] : 'product-' . $index;
		$label       = isset( $product['label'] ) ? $product['label'] : '';
		$description = isset( $product['description'] ) ? $product['description'] : '';
		$price       = isset( $product['price'] ) ? $product['price'] : '';
		$image       = isset( $product['image'] ) ? $product['image'] : '';
		$category    = isset( $product['category'] ) ? $product['category'] : '';
		$name_base   = self::OPTION_NAME . '[' . $index . ']';
		?>
		<div class="dqb-product-row" data-index="<?php echo esc_attr( $index ); ?>">
			<div class="dqb-product-fields">
				<div class="dqb-field dqb-field-image">
					<label><?php esc_html_e( 'Visuel', 'divi-quote-builder' ); ?></label>
					<div class="dqb-image-preview">
						<?php if ( $image ) : ?>
							<img src="<?php echo esc_url( $image ); ?>" alt="" style="max-width:80px;height:auto;" />
						<?php endif; ?>
					</div>
					<input type="hidden" name="<?php echo esc_attr( $name_base ); ?>[image]" value="<?php echo esc_attr( $image ); ?>" class="dqb-input-image" />
					<button type="button" class="button dqb-upload-image"><?php esc_html_e( 'Choisir une image', 'divi-quote-builder' ); ?></button>
				</div>
				<div class="dqb-field">
					<label><?php esc_html_e( 'Label', 'divi-quote-builder' ); ?></label>
					<input type="text" name="<?php echo esc_attr( $name_base ); ?>[label]" value="<?php echo esc_attr( $label ); ?>" placeholder="<?php esc_attr_e( 'Nom du produit', 'divi-quote-builder' ); ?>" class="regular-text" />
				</div>
				<div class="dqb-field">
					<label><?php esc_html_e( 'Description (optionnel)', 'divi-quote-builder' ); ?></label>
					<textarea name="<?php echo esc_attr( $name_base ); ?>[description]" rows="2" class="large-text" placeholder="<?php esc_attr_e( 'Courte description', 'divi-quote-builder' ); ?>"><?php echo esc_textarea( $description ); ?></textarea>
				</div>
				<div class="dqb-field dqb-field-price">
					<label><?php esc_html_e( 'Prix', 'divi-quote-builder' ); ?></label>
					<input type="number" name="<?php echo esc_attr( $name_base ); ?>[price]" value="<?php echo esc_attr( $price ); ?>" step="0.01" min="0" placeholder="0.00" />
				</div>
				<div class="dqb-field">
					<label><?php esc_html_e( 'Catégorie (optionnel)', 'divi-quote-builder' ); ?></label>
					<input type="text" name="<?php echo esc_attr( $name_base ); ?>[category]" value="<?php echo esc_attr( $category ); ?>" placeholder="<?php esc_attr_e( 'Ex: website, app, general', 'divi-quote-builder' ); ?>" class="regular-text" />
				</div>
				<input type="hidden" name="<?php echo esc_attr( $name_base ); ?>[id]" value="<?php echo esc_attr( $id ); ?>" />
			</div>
			<div class="dqb-product-actions">
				<button type="button" class="button dqb-remove-product" aria-label="<?php esc_attr_e( 'Supprimer', 'divi-quote-builder' ); ?>"><?php esc_html_e( 'Supprimer', 'divi-quote-builder' ); ?></button>
			</div>
		</div>
		<?php
	}

	/**
	 * AJAX save (optionnel, si on préfère sauvegarder en AJAX). Non utilisé pour l'instant : formulaire classique options.php.
	 */
	public function ajax_save_products() {
		check_ajax_referer( 'divi_quote_builder_admin', 'nonce' );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'Capacité insuffisante.', 'divi-quote-builder' ) ) );
		}
		$products = isset( $_POST['products'] ) && is_array( $_POST['products'] ) ? $this->sanitize_products( wp_unslash( $_POST['products'] ) ) : array();
		update_option( self::OPTION_NAME, $products );
		wp_send_json_success( array( 'message' => __( 'Produits enregistrés.', 'divi-quote-builder' ) ) );
	}
}
