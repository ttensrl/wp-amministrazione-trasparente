<?php
/**
 * Accesso alla configurazione delle sezioni e ai relativi termini.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Sezioni (config) e mappatura chiave -> termine.
 */
class Sections {

	const TAXONOMY = 'sezione_trasparenza';
	const TERM_KEY = '_at_key';

	/**
	 * Config in memoria.
	 *
	 * @var array|null
	 */
	private static $config = null;

	/**
	 * Tutte le sezioni (ordine della config, i genitori prima dei figli).
	 *
	 * @return array<string,array>
	 */
	public static function all() {
		if ( null === self::$config ) {
			$config       = require AT_PATH . 'config/sezioni-bandi.php';
			self::$config = (array) apply_filters( 'at_bandi_sezioni', $config );
		}
		return self::$config;
	}

	/**
	 * Una sezione.
	 *
	 * @param string $key Chiave.
	 * @return array|null
	 */
	public static function get( $key ) {
		$all = self::all();
		return isset( $all[ $key ] ) ? $all[ $key ] : null;
	}

	/**
	 * Figli diretti di una sezione.
	 *
	 * @param string|null $key Chiave del genitore (null = radici).
	 * @return string[] Chiavi.
	 */
	public static function children( $key ) {
		$out = array();
		foreach ( self::all() as $k => $s ) {
			if ( ( isset( $s['parent'] ) ? $s['parent'] : null ) === $key ) {
				$out[] = $k;
			}
		}
		return $out;
	}

	/**
	 * Profondita' di una sezione (0 = radice).
	 *
	 * @param string $key Chiave.
	 * @return int
	 */
	public static function depth( $key ) {
		$depth = 0;
		$s     = self::get( $key );
		while ( $s && ! empty( $s['parent'] ) ) {
			++$depth;
			$s = self::get( $s['parent'] );
		}
		return $depth;
	}

	/**
	 * ID del termine associato a una chiave.
	 *
	 * @param string $key Chiave della sezione.
	 * @return int 0 se il termine non esiste.
	 */
	public static function term_id( $key ) {
		$terms = get_terms(
			array(
				'taxonomy'   => self::TAXONOMY,
				'hide_empty' => false,
				'fields'     => 'ids',
				'number'     => 1,
				'meta_query' => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
					array(
						'key'   => self::TERM_KEY,
						'value' => $key,
					),
				),
			)
		);
		return ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? (int) $terms[0] : 0;
	}

	/**
	 * ID dei termini per un elenco di chiavi o di slug.
	 *
	 * @param string[] $keys Chiavi.
	 * @return int[]
	 */
	public static function term_ids( array $keys ) {
		$ids = array();
		foreach ( $keys as $key ) {
			$key = sanitize_key( $key );
			$id  = self::term_id( $key );
			if ( ! $id ) {
				$term = get_term_by( 'slug', $key, self::TAXONOMY );
				$id   = $term ? (int) $term->term_id : 0;
			}
			if ( $id ) {
				$ids[] = $id;
			}
		}
		return array_values( array_unique( $ids ) );
	}
}
