<?php
/**
 * Bootstrap del plugin e registro dei moduli.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Core;

use Amministrazione_Trasparente\Modules\Bandi\Module as BandiModule;
use Amministrazione_Trasparente\Modules\Trasparenza\Cli as TrasparenzaCli;
use Amministrazione_Trasparente\Modules\Trasparenza\Module as TrasparenzaModule;

defined( 'ABSPATH' ) || exit;

/**
 * Punto di ingresso. Ogni obbligo della griglia OIV sara' un modulo.
 */
class Plugin {

	/**
	 * Istanza unica.
	 *
	 * @var Plugin|null
	 */
	private static $instance = null;

	/**
	 * Moduli registrati.
	 *
	 * @var object[]
	 */
	private $modules = array();

	/**
	 * Istanza unica.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Avvia il plugin.
	 *
	 * @return void
	 */
	public function boot() {
		add_action( 'init', array( $this, 'load_textdomain' ), 1 );

		$this->modules = apply_filters(
			'at_modules',
			array(
				'bandi'       => new BandiModule(),
				'trasparenza' => new TrasparenzaModule(),
			)
		);

		foreach ( $this->modules as $module ) {
			$module->register();
		}

		if ( defined( 'WP_CLI' ) && WP_CLI ) {
			\WP_CLI::add_command( 'at bandi', Cli::class );
			\WP_CLI::add_command( 'at trasparenza', TrasparenzaCli::class );
		}
	}

	/**
	 * Carica le traduzioni.
	 *
	 * @return void
	 */
	public function load_textdomain() {
		load_plugin_textdomain( 'amministrazione-trasparente', false, dirname( plugin_basename( AT_FILE ) ) . '/languages' );
	}

	/**
	 * Restituisce un modulo.
	 *
	 * @param string $key Chiave del modulo.
	 * @return object|null
	 */
	public function module( $key ) {
		return isset( $this->modules[ $key ] ) ? $this->modules[ $key ] : null;
	}
}
