<?php
/**
 * Sanitizzazione e lettura dei campi del bando.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Campi opzionali sui bandi (CIG, CUP, link BDNCP).
 */
class Fields {

	/**
	 * CIG: 10 caratteri alfanumerici.
	 *
	 * @param mixed $value Valore.
	 * @return string
	 */
	public static function sanitize_cig( $value ) {
		$value = strtoupper( preg_replace( '/[^A-Za-z0-9]/', '', (string) $value ) );
		return preg_match( '/^[A-Z0-9]{10}$/', $value ) ? $value : '';
	}

	/**
	 * CUP: 15 caratteri alfanumerici.
	 *
	 * @param mixed $value Valore.
	 * @return string
	 */
	public static function sanitize_cup( $value ) {
		$value = strtoupper( preg_replace( '/[^A-Za-z0-9]/', '', (string) $value ) );
		return preg_match( '/^[A-Z0-9]{15}$/', $value ) ? $value : '';
	}

	/**
	 * URL assoluto http(s).
	 *
	 * @param mixed $value Valore.
	 * @return string
	 */
	public static function sanitize_url( $value ) {
		$url = esc_url_raw( trim( (string) $value ), array( 'http', 'https' ) );
		return ( $url && wp_http_validate_url( $url ) ) ? $url : '';
	}

	/**
	 * CIG del bando: dal meta; in mancanza, estratto dal titolo se il filtro lo consente.
	 *
	 * L'estrazione e' solo in lettura (nessuna scrittura sul record).
	 *
	 * @param int|\WP_Post $post Post.
	 * @return string
	 */
	public static function cig( $post ) {
		$post = get_post( $post );
		if ( ! $post ) {
			return '';
		}
		$cig = (string) get_post_meta( $post->ID, 'at_cig', true );
		if ( '' !== $cig ) {
			return $cig;
		}
		if ( apply_filters( 'at_bandi_cig_dal_titolo', true, $post ) && preg_match( '/\bCIG[\s:.\-]*([A-Z0-9]{10})\b/i', wp_strip_all_tags( $post->post_title ), $m ) ) {
			return strtoupper( $m[1] );
		}
		return '';
	}

	/**
	 * Link BDNCP del bando.
	 *
	 * @param int|\WP_Post $post Post.
	 * @return string
	 */
	public static function link_bdncp( $post ) {
		$post = get_post( $post );
		return $post ? (string) get_post_meta( $post->ID, 'at_link_bdncp', true ) : '';
	}
}
