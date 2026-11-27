<?php
/**
 * Creazione (idempotente, solo additiva) delle pagine della sezione "Amministrazione trasparente".
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Trasparenza;

defined( 'ABSPATH' ) || exit;

/**
 * Crea le pagine mancanti sotto una pagina radice. Non modifica mai pagine esistenti
 * se non per aggiungere il meta di collegamento a quelle gia' presenti con lo stesso percorso.
 */
class Pages {

	const META_KEY = '_at_ts_key';

	/**
	 * Popola le pagine.
	 *
	 * @param int      $root_id Pagina radice ("Amministrazione trasparente").
	 * @param string   $status  Stato delle pagine create.
	 * @param bool     $dry     Solo simulazione.
	 * @param callable $log     Funzione di log (riceve una stringa).
	 * @return array{created:int,linked:int,existing:int}
	 */
	public static function populate( $root_id, $status = 'draft', $dry = false, $log = null ) {
		$log   = $log ? $log : static function () {};
		$stats = array(
			'created'  => 0,
			'linked'   => 0,
			'existing' => 0,
		);

		if ( ! $dry && ! get_post_meta( $root_id, self::META_KEY, true ) ) {
			update_post_meta( $root_id, self::META_KEY, Structure::ROOT_KEY );
		}

		foreach ( Structure::tree() as $l1 ) {
			$l1_id = self::ensure( $l1['key'], $l1['titolo'], $root_id, $status, $dry, $stats, $log );
			if ( 'bandi' === $l1['modulo'] ) {
				continue;
			}
			foreach ( $l1['figli'] as $l2 ) {
				self::ensure( $l2['key'], $l2['titolo'], $l1_id, $status, $dry, $stats, $log );
			}
		}
		return $stats;
	}

	/**
	 * Trova o crea una pagina.
	 *
	 * @param string   $key       Chiave.
	 * @param string   $title     Titolo.
	 * @param int      $parent_id Genitore.
	 * @param string   $status    Stato.
	 * @param bool     $dry       Simulazione.
	 * @param array    $stats     Contatori (per riferimento).
	 * @param callable $log       Log.
	 * @return int ID della pagina (0 in dry-run se nuova).
	 */
	private static function ensure( $key, $title, $parent_id, $status, $dry, array &$stats, $log ) {
		$by_key = self::find_by_key( $key );
		if ( $by_key ) {
			++$stats['existing'];
			$log( sprintf( '= %s (#%d)', $key, $by_key ) );
			return $by_key;
		}

		// Pagina gia' presente allo stesso percorso: la si adotta, senza toccarla.
		$parent_path = $parent_id ? (string) get_page_uri( $parent_id ) : '';
		$slug        = sanitize_title( $title );
		$found       = get_page_by_path( ( '' !== $parent_path ? $parent_path . '/' : '' ) . $slug );
		if ( $found && 'page' === $found->post_type ) {
			if ( ! $dry ) {
				update_post_meta( $found->ID, self::META_KEY, $key );
			}
			++$stats['linked'];
			$log( sprintf( '~ %s collegata alla pagina esistente #%d', $key, $found->ID ) );
			return (int) $found->ID;
		}

		if ( $dry ) {
			$log( sprintf( '+ %s "%s" (figlia di #%d)', $key, $title, $parent_id ) );
			++$stats['created'];
			return 0;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => $status,
				'post_title'   => $title,
				'post_parent'  => $parent_id,
				'post_content' => '',
				'meta_input'   => array( self::META_KEY => $key ),
			),
			true
		);
		if ( is_wp_error( $post_id ) ) {
			$log( sprintf( '! %s: %s', $key, $post_id->get_error_message() ) );
			return 0;
		}
		++$stats['created'];
		$log( sprintf( '+ %s -> #%d', $key, $post_id ) );
		return (int) $post_id;
	}

	/**
	 * Pagina collegata a una chiave.
	 *
	 * @param string $key Chiave.
	 * @return int
	 */
	public static function find_by_key( $key ) {
		$ids = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'no_found_rows'  => true,
				'meta_key'       => self::META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		return $ids ? (int) $ids[0] : 0;
	}
}
