<?php
/**
 * Caricamento template sovrascrivibili dal tema.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Cerca prima in <tema>/amministrazione-trasparente/, poi nel plugin.
 */
class Templates {

	/**
	 * Carica un template.
	 *
	 * @param string $name Nome del file.
	 * @param array  $vars Variabili disponibili nel template.
	 * @return void
	 */
	public static function load( $name, array $vars = array() ) {
		$file = locate_template( 'amministrazione-trasparente/' . $name );
		if ( ! $file ) {
			$file = AT_PATH . 'templates/' . $name;
		}
		$file = apply_filters( 'at_template_file', $file, $name );
		if ( ! is_readable( $file ) ) {
			return;
		}
		// phpcs:ignore WordPress.PHP.DontExtract.extract_extract
		extract( $vars, EXTR_SKIP );
		include $file;
	}
}
