<?php
/**
 * Modulo Bandi di gara e contratti.
 *
 * Il CPT `bandi` e' oggi registrato da CPT UI: qui NON viene ri-registrato.
 * Il modulo aggiunge solo tassonomia e meta, senza toccare slug, rewrite o supports.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Registrazione di tassonomia, meta, metabox e invalidazione cache.
 */
class Module {

	const POST_TYPE = 'bandi';

	/**
	 * Aggancia gli hook.
	 *
	 * @return void
	 */
	public function register() {
		add_action( 'init', array( $this, 'register_taxonomy' ), 20 );
		add_action( 'init', array( $this, 'register_meta' ), 20 );
		add_action( 'admin_notices', array( $this, 'maybe_notice_missing_cpt' ) );
		add_action( 'restrict_manage_posts', array( $this, 'admin_filter' ) );

		add_action( 'save_post_' . self::POST_TYPE, array( Query::class, 'flush_cache' ) );
		add_action( 'deleted_post', array( Query::class, 'flush_cache' ) );
		add_action( 'trashed_post', array( Query::class, 'flush_cache' ) );
		add_action( 'set_object_terms', array( Query::class, 'flush_cache' ) );

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );

		( new BandoMetabox() )->register();
		( new PageBinding() )->register();
	}

	/**
	 * Tassonomia "Sezione trasparenza".
	 *
	 * Non ha URL pubblici (nessuna collisione con le pagine esistenti).
	 *
	 * @return void
	 */
	public function register_taxonomy() {
		register_taxonomy(
			Sections::TAXONOMY,
			array( self::POST_TYPE ),
			array(
				'labels'             => array(
					'name'          => __( 'Sezioni trasparenza', 'amministrazione-trasparente' ),
					'singular_name' => __( 'Sezione trasparenza', 'amministrazione-trasparente' ),
					'menu_name'     => __( 'Sezioni trasparenza', 'amministrazione-trasparente' ),
					'all_items'     => __( 'Tutte le sezioni', 'amministrazione-trasparente' ),
					'edit_item'     => __( 'Modifica sezione', 'amministrazione-trasparente' ),
					'add_new_item'  => __( 'Aggiungi sezione', 'amministrazione-trasparente' ),
					'search_items'  => __( 'Cerca sezioni', 'amministrazione-trasparente' ),
				),
				'hierarchical'       => true,
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'show_in_nav_menus'  => false,
				'show_admin_column'  => true,
				'show_in_quick_edit' => true,
				'show_in_rest'       => true,
				'rewrite'            => false,
				'query_var'          => false,
			)
		);
	}

	/**
	 * Meta dei bandi: opzionali, additivi.
	 *
	 * @return void
	 */
	public function register_meta() {
		$common = array(
			'type'           => 'string',
			'single'         => true,
			'show_in_rest'   => true,
			'auth_callback'  => static function () {
				return current_user_can( 'edit_posts' );
			},
		);

		register_post_meta( self::POST_TYPE, 'at_cig', array_merge( $common, array( 'sanitize_callback' => array( Fields::class, 'sanitize_cig' ) ) ) );
		register_post_meta( self::POST_TYPE, 'at_cup', array_merge( $common, array( 'sanitize_callback' => array( Fields::class, 'sanitize_cup' ) ) ) );
		register_post_meta( self::POST_TYPE, 'at_link_bdncp', array_merge( $common, array( 'sanitize_callback' => array( Fields::class, 'sanitize_url' ) ) ) );
	}

	/**
	 * Avviso se il CPT non esiste.
	 *
	 * @return void
	 */
	public function maybe_notice_missing_cpt() {
		if ( post_type_exists( self::POST_TYPE ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Amministrazione Trasparente: il tipo di contenuto "bandi" non è registrato. La tassonomia e i meta non avranno effetto finché non esiste.', 'amministrazione-trasparente' ) . '</p></div>';
	}

	/**
	 * Filtro per sezione nella lista admin dei bandi.
	 *
	 * @param string $post_type Tipo corrente.
	 * @return void
	 */
	public function admin_filter( $post_type ) {
		if ( self::POST_TYPE !== $post_type ) {
			return;
		}
		$selected = isset( $_GET[ Sections::TAXONOMY ] ) ? sanitize_title( wp_unslash( $_GET[ Sections::TAXONOMY ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		wp_dropdown_categories(
			array(
				'show_option_all' => __( 'Tutte le sezioni', 'amministrazione-trasparente' ),
				'taxonomy'        => Sections::TAXONOMY,
				'name'            => Sections::TAXONOMY,
				'value_field'     => 'slug',
				'selected'        => $selected,
				'hierarchical'    => true,
				'hide_empty'      => false,
				'show_count'      => false,
			)
		);
	}

	/**
	 * CSS minimo del frontend (caricato solo se l'elenco e' presente: vedi Renderer).
	 *
	 * @return void
	 */
	public function enqueue_assets() {
		wp_register_style( 'at-bandi', AT_URL . 'assets/css/bandi.css', array(), AT_VERSION );
	}
}
