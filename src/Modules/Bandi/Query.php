<?php
/**
 * Query dei bandi e anni disponibili.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Costruzione della WP_Query (sempre WP_Query/get_terms, mai SQL diretto).
 */
class Query {

	const CACHE_OPTION = 'at_bandi_cache_v';

	/**
	 * Argomenti di WP_Query.
	 *
	 * @param array $a Parametri: term_ids, children, anno, per_page, paged, order.
	 * @return array
	 */
	public static function args( array $a ) {
		$args = array(
			'post_type'      => Module::POST_TYPE,
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, min( 100, (int) $a['per_page'] ) ),
			'paged'          => max( 1, (int) $a['paged'] ),
			'orderby'        => 'date',
			'order'          => 'ASC' === strtoupper( (string) $a['order'] ) ? 'ASC' : 'DESC',
		);

		if ( ! empty( $a['term_ids'] ) ) {
			$args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy'         => Sections::TAXONOMY,
					'field'            => 'term_id',
					'terms'            => array_map( 'intval', $a['term_ids'] ),
					'include_children' => ! empty( $a['children'] ),
				),
			);
		}

		if ( ! empty( $a['anno'] ) ) {
			// Anno della data di pubblicazione.
			$args['date_query'] = array( array( 'year' => (int) $a['anno'] ) );
		}

		return $args;
	}

	/**
	 * Anni disponibili (dei bandi effettivamente presenti per i termini indicati), decrescenti.
	 *
	 * @param int[] $term_ids Termini (vuoto = tutti).
	 * @param bool  $children Includi sotto-termini.
	 * @return int[]
	 */
	public static function years( array $term_ids, $children = true ) {
		$key    = 'at_bandi_years_' . md5( wp_json_encode( array( $term_ids, (bool) $children, get_option( self::CACHE_OPTION, 0 ) ) ) );
		$cached = get_transient( $key );
		if ( is_array( $cached ) ) {
			return $cached;
		}

		$args                           = self::args(
			array(
				'term_ids' => $term_ids,
				'children' => $children,
				'per_page' => 100,
				'paged'    => 1,
				'order'    => 'DESC',
			)
		);
		$args['posts_per_page']         = -1;
		$args['no_found_rows']          = true;
		$args['update_post_meta_cache'] = false;
		$args['update_post_term_cache'] = false;

		$years = array();
		$q     = new \WP_Query( $args );
		foreach ( $q->posts as $p ) {
			$years[ (int) mysql2date( 'Y', $p->post_date, false ) ] = true;
		}
		$years = array_keys( $years );
		rsort( $years );

		set_transient( $key, $years, DAY_IN_SECONDS );
		return $years;
	}

	/**
	 * Data dell'ultima modifica tra i bandi della sezione.
	 *
	 * @param int[] $term_ids Termini.
	 * @param bool  $children Includi sotto-termini.
	 * @return string Data MySQL (GMT) o ''.
	 */
	public static function last_update( array $term_ids, $children = true ) {
		$args                   = self::args(
			array(
				'term_ids' => $term_ids,
				'children' => $children,
				'per_page' => 1,
				'paged'    => 1,
				'order'    => 'DESC',
			)
		);
		$args['orderby']        = 'modified';
		$args['no_found_rows']  = true;
		$q                      = new \WP_Query( $args );
		return $q->have_posts() ? (string) $q->posts[0]->post_modified_gmt : '';
	}

	/**
	 * Invalida la cache degli anni.
	 *
	 * @return void
	 */
	public static function flush_cache() {
		update_option( self::CACHE_OPTION, microtime( true ), false );
	}
}
