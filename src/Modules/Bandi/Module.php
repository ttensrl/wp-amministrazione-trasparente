<?php
/**
 * Modulo Bandi di gara e contratti.
 *
 * Nel sito ASL attuale il CPT `bandi` e' registrato da CPT UI e non viene mai ri-registrato:
 * il plugin lo registra solo se non esiste (vedi register_post_type()).
 * Il modulo aggiunge tassonomia e meta, senza toccare slug, rewrite o supports di un CPT esistente.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Registrazione di tassonomia, meta, metabox e invalidazione cache.
 */
class Module {

	/** Nome di default del CPT (quello di CPT UI nel sito attuale). */
	const POST_TYPE = 'bandi';

	/**
	 * Nome del CPT dei bandi, configurabile dal tema o da un plugin.
	 *
	 * Esempio per il tema del restyling: add_filter( 'at_bandi_post_type', fn() => 'bando' );
	 *
	 * @return string
	 */
	public static function post_type() {
		$type = sanitize_key( (string) apply_filters( 'at_bandi_post_type', self::POST_TYPE ) );
		return '' !== $type ? $type : self::POST_TYPE;
	}

	/**
	 * Indica se il post e' di tipo bando.
	 *
	 * @param int|\WP_Post $post Post.
	 * @return bool
	 */
	public static function is_bando( $post ) {
		return get_post_type( $post ) === self::post_type();
	}

	/**
	 * Svuota la cache degli anni quando si salva un bando.
	 *
	 * @param int $post_id ID.
	 * @return void
	 */
	public function on_save_post( $post_id ) {
		if ( self::is_bando( $post_id ) ) {
			Query::flush_cache();
		}
	}

	/**
	 * Aggancia gli hook.
	 *
	 * @return void
	 */
	public function register() {
		add_action( 'init', array( $this, 'register_post_type' ), 15 );
		add_action( 'init', array( $this, 'register_taxonomy' ), 20 );
		add_action( 'init', array( $this, 'register_meta' ), 20 );
		add_action( 'admin_notices', array( $this, 'maybe_notice_missing_cpt' ) );
		add_action( 'restrict_manage_posts', array( $this, 'admin_filter' ) );

		add_action( 'save_post', array( $this, 'on_save_post' ) );
		add_action( 'deleted_post', array( Query::class, 'flush_cache' ) );
		add_action( 'trashed_post', array( Query::class, 'flush_cache' ) );
		add_action( 'set_object_terms', array( Query::class, 'flush_cache' ) );

		add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ) );

		( new BandoMetabox() )->register();
		( new PageBinding() )->register();
	}

	/**
	 * Registra il CPT dei bandi solo se nessun altro lo ha gia' registrato.
	 *
	 * Nel sito ASL attuale il CPT `bandi` e' di CPT UI (registrato a init 10): qui non viene toccato.
	 * Nei siti che non hanno il CPT (nuovo tema) lo registra il plugin. Disattivabile con
	 * il filtro `at_bandi_registra_cpt`.
	 *
	 * @return void
	 */
	public function register_post_type() {
		$type = self::post_type();
		if ( post_type_exists( $type ) || ! apply_filters( 'at_bandi_registra_cpt', true ) ) {
			return;
		}
		register_post_type(
			$type,
			array(
				'labels'       => array(
					'name'               => __( 'Bandi', 'amministrazione-trasparente' ),
					'singular_name'      => __( 'Bando', 'amministrazione-trasparente' ),
					'add_new'            => __( 'Aggiungi bando', 'amministrazione-trasparente' ),
					'add_new_item'       => __( 'Aggiungi un bando', 'amministrazione-trasparente' ),
					'edit_item'          => __( 'Modifica il bando', 'amministrazione-trasparente' ),
					'view_item'          => __( 'Visualizza il bando', 'amministrazione-trasparente' ),
					'search_items'       => __( 'Cerca bandi', 'amministrazione-trasparente' ),
					'not_found'          => __( 'Nessun bando trovato', 'amministrazione-trasparente' ),
					'not_found_in_trash' => __( 'Nessun bando nel cestino', 'amministrazione-trasparente' ),
					'all_items'          => __( 'Tutti i bandi', 'amministrazione-trasparente' ),
				),
				'public'       => true,
				'has_archive'  => 'bandi',
				'rewrite'      => array( 'slug' => 'bandi' ),
				'menu_icon'    => 'dashicons-media-text',
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
			)
		);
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
			array( self::post_type() ),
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
			'type'          => 'string',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
		);

		register_post_meta( self::post_type(), 'at_cig', array_merge( $common, array( 'sanitize_callback' => array( Fields::class, 'sanitize_cig' ) ) ) );
		register_post_meta( self::post_type(), 'at_cup', array_merge( $common, array( 'sanitize_callback' => array( Fields::class, 'sanitize_cup' ) ) ) );
		register_post_meta( self::post_type(), 'at_link_bdncp', array_merge( $common, array( 'sanitize_callback' => array( Fields::class, 'sanitize_url' ) ) ) );
	}

	/**
	 * Avviso se il CPT non esiste.
	 *
	 * @return void
	 */
	public function maybe_notice_missing_cpt() {
		if ( post_type_exists( self::post_type() ) || ! current_user_can( 'manage_options' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'Amministrazione Trasparente: il tipo di contenuto dei bandi non è registrato. La tassonomia e i meta non avranno effetto finché non esiste.', 'amministrazione-trasparente' ) . '</p></div>';
	}

	/**
	 * Filtro per sezione nella lista admin dei bandi.
	 *
	 * @param string $post_type Tipo corrente.
	 * @return void
	 */
	public function admin_filter( $post_type ) {
		if ( self::post_type() !== $post_type ) {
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
		/**
		 * Permette al tema di usare i propri stili: con false il CSS del plugin non viene caricato.
		 */
		if ( ! apply_filters( 'at_bandi_enqueue_css', true ) ) {
			return;
		}
		wp_register_style( 'at-bandi', AT_URL . 'assets/css/bandi.css', array(), AT_VERSION );
	}
}
