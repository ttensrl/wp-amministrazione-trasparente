<?php
/**
 * Rendering dell'elenco dei bandi (indipendente dal page builder).
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Produce l'HTML dell'elenco con filtro per anno e paginazione, via GET e senza JavaScript.
 */
class Renderer {

	/**
	 * Valori predefiniti.
	 *
	 * @return array
	 */
	public static function defaults() {
		return array(
			'sezioni'      => array(),
			'children'     => true,
			'anno_default' => 'tutti',
			'filtro_anno'  => true,
			'per_page'     => 20,
			'colonne'      => array( 'cig', 'data', 'bdncp' ),
			'vuoto'        => '',
			'instance'     => 'main',
			'caption'      => '',
			'order'        => 'DESC',
			'show_updated' => true,
		);
	}

	/**
	 * Render.
	 *
	 * @param array $args Argomenti (vedi at_bandi_render()).
	 * @return string
	 */
	public static function render( $args = array() ) {
		$a = wp_parse_args( (array) apply_filters( 'at_bandi_render_args', $args ), self::defaults() );

		$instance = sanitize_key( (string) $a['instance'] );
		$instance = '' === $instance ? 'main' : $instance;
		$p_anno   = 'at_anno_' . $instance;
		$p_pag    = 'at_pag_' . $instance;

		$term_ids = Sections::term_ids( array_map( 'strval', (array) $a['sezioni'] ) );
		$children = (bool) $a['children'];

		// Se erano state richieste sezioni ma nessun termine esiste, non mostrare "tutti i bandi".
		$no_terms = ! empty( $a['sezioni'] ) && empty( $term_ids );

		$years = $no_terms ? array() : Query::years( $term_ids, $children );

		// Anno selezionato: GET > predefinito. Un anno non valido equivale a "tutti".
		$anno = 0;
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET[ $p_anno ] ) ) {
			$req  = sanitize_text_field( wp_unslash( $_GET[ $p_anno ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
			$anno = ( preg_match( '/^\d{4}$/', $req ) && in_array( (int) $req, $years, true ) ) ? (int) $req : 0;
		} elseif ( 'corrente' === $a['anno_default'] ) {
			$cur  = (int) wp_date( 'Y' );
			$anno = in_array( $cur, $years, true ) ? $cur : 0;
		} elseif ( preg_match( '/^\d{4}$/', (string) $a['anno_default'] ) && in_array( (int) $a['anno_default'], $years, true ) ) {
			$anno = (int) $a['anno_default'];
		}

		$paged = isset( $_GET[ $p_pag ] ) ? max( 1, absint( wp_unslash( $_GET[ $p_pag ] ) ) ) : 1; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$query = null;
		if ( ! $no_terms ) {
			$query = new \WP_Query(
				Query::args(
					array(
						'term_ids' => $term_ids,
						'children' => $children,
						'anno'     => $anno,
						'per_page' => $a['per_page'],
						'paged'    => $paged,
						'order'    => $a['order'],
					)
				)
			);
		}

		$base_url = self::base_url();
		$keep     = self::other_params( $p_anno, $p_pag );

		$cols = array_map( 'sanitize_key', (array) $a['colonne'] );

		$vars = array(
			'instance'     => $instance,
			'caption'      => (string) $a['caption'],
			'query'        => $query,
			'cols'         => $cols,
			'show_filter'  => (bool) $a['filtro_anno'] && ! empty( $years ),
			'years'        => $years,
			'anno'         => $anno,
			'p_anno'       => $p_anno,
			'p_pag'        => $p_pag,
			'paged'        => $paged,
			'base_url'     => $base_url,
			'keep'         => $keep,
			'empty_text'   => '' !== trim( (string) $a['vuoto'] ) ? (string) $a['vuoto'] : __( 'Nessun atto pubblicato in questa sezione.', 'amministrazione-trasparente' ),
			'updated'      => $no_terms ? '' : Query::last_update( $term_ids, $children ),
			'pagination'   => '',
			'found'        => $query ? (int) $query->found_posts : 0,
			'custom_empty' => '' !== trim( (string) $a['vuoto'] ),
			'show_updated' => (bool) $a['show_updated'],
			'reset_url'    => esc_url_raw( add_query_arg( $keep, $base_url ) ),
		);

		if ( $query && $query->max_num_pages > 1 ) {
			$add = $keep;
			if ( $anno ) {
				$add[ $p_anno ] = $anno;
			}
			$vars['pagination'] = paginate_links(
				array(
					'base'      => esc_url_raw( add_query_arg( array_merge( $add, array( $p_pag => '%#%' ) ), $base_url ) ),
					'format'    => '',
					'current'   => $paged,
					'total'     => (int) $query->max_num_pages,
					'type'      => 'list',
					'prev_text' => __( '« Precedente', 'amministrazione-trasparente' ),
					'next_text' => __( 'Successiva »', 'amministrazione-trasparente' ),
				)
			);
		}

		wp_enqueue_style( 'at-bandi' );

		ob_start();
		Templates::load( 'bandi-elenco.php', $vars );
		wp_reset_postdata();
		return (string) ob_get_clean();
	}

	/**
	 * URL della pagina corrente senza parametri di query.
	 *
	 * @return string
	 */
	private static function base_url() {
		if ( in_the_loop() && is_singular() ) {
			return get_permalink();
		}
		$path = isset( $_SERVER['REQUEST_URI'] ) ? (string) strtok( wp_unslash( $_SERVER['REQUEST_URI'] ), '?' ) : '/'; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		return esc_url_raw( home_url( $path ) );
	}

	/**
	 * Parametri "at_*" di altre istanze, da preservare.
	 *
	 * @param string $p_anno Parametro anno di questa istanza.
	 * @param string $p_pag  Parametro pagina di questa istanza.
	 * @return array<string,string>
	 */
	private static function other_params( $p_anno, $p_pag ) {
		$keep = array();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		foreach ( $_GET as $k => $v ) {
			$k = sanitize_key( $k );
			if ( 0 === strpos( $k, 'at_' ) && ! in_array( $k, array( $p_anno, $p_pag ), true ) && is_scalar( $v ) ) {
				$keep[ $k ] = sanitize_text_field( wp_unslash( (string) $v ) );
			}
		}
		return $keep;
	}
}
