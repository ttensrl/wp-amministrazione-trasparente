<?php
/**
 * Funzioni pubbliche (template tag) per i temi.
 *
 * @package Amministrazione_Trasparente
 */

use Amministrazione_Trasparente\Modules\Bandi\Renderer;

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'at_bandi_render' ) ) {
	/**
	 * Restituisce l'elenco dei bandi gia' renderizzato (HTML escapato).
	 *
	 * Argomenti: sezioni (array di chiavi o slug), children (bool), anno_default
	 * (tutti|corrente|YYYY), filtro_anno (bool), per_page (int), colonne (array),
	 * vuoto (string), instance (string), caption (string), order (ASC|DESC).
	 *
	 * @param array $args Argomenti.
	 * @return string
	 */
	function at_bandi_render( $args = array() ) {
		return Renderer::render( $args );
	}
}

/**
 * Aggancio per i temi: do_action( 'at_bandi_elenco', array( 'sezioni' => array( 'documenti-di-gara' ) ) );
 */
add_action(
	'at_bandi_elenco',
	static function ( $args = array() ) {
		// Il markup e' prodotto da template che escapano ogni valore.
		echo at_bandi_render( (array) $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
);
