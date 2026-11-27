<?php
/**
 * Struttura della sezione "Amministrazione trasparente" letta da config/sezioni-trasparenza.php.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Trasparenza;

defined( 'ABSPATH' ) || exit;

/**
 * Sotto-sezioni di primo e secondo livello, con chiavi stabili.
 */
class Structure {

	const ROOT_KEY = 'root';

	/**
	 * Albero: elenco di sotto-sezioni di primo livello.
	 *
	 * Ogni voce: key, titolo, modulo, figli (array di array con key, titolo).
	 *
	 * @return array<int,array<string,mixed>>
	 */
	public static function tree() {
		static $tree = null;
		if ( null === $tree ) {
			$raw  = (array) apply_filters( 'at_trasparenza_sezioni', require AT_PATH . 'config/sezioni-trasparenza.php' );
			$tree = array();
			foreach ( $raw as $l1 ) {
				$kids = array();
				foreach ( (array) ( $l1['figli'] ?? array() ) as $title ) {
					$kids[] = array(
						'key'    => $l1['key'] . '/' . sanitize_title( $title ),
						'titolo' => $title,
					);
				}
				$tree[] = array(
					'key'    => $l1['key'],
					'titolo' => $l1['titolo'],
					'modulo' => isset( $l1['modulo'] ) ? $l1['modulo'] : '',
					'figli'  => $kids,
				);
			}
		}
		return $tree;
	}
}
