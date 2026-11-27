<?php
/**
 * Plugin Name:       Amministrazione Trasparente
 * Description:       Strumenti per la sezione Amministrazione trasparente, indipendenti dal page builder. Primo modulo: Bandi di gara e contratti.
 * Version:           0.1.0
 * Requires at least: 6.0
 * Requires PHP:      7.4
 * Author:            ASL Roma 3
 * License:           GPL-2.0-or-later
 * Text Domain:       amministrazione-trasparente
 * Domain Path:       /languages
 *
 * @package Amministrazione_Trasparente
 */

defined( 'ABSPATH' ) || exit;

define( 'AT_VERSION', '0.1.0' );
define( 'AT_FILE', __FILE__ );
define( 'AT_PATH', plugin_dir_path( __FILE__ ) );
define( 'AT_URL', plugin_dir_url( __FILE__ ) );

spl_autoload_register(
	static function ( $class_name ) {
		$prefix = 'Amministrazione_Trasparente\\';
		if ( 0 !== strpos( $class_name, $prefix ) ) {
			return;
		}
		$relative = str_replace( '\\', '/', substr( $class_name, strlen( $prefix ) ) );
		$file     = AT_PATH . 'src/' . $relative . '.php';
		if ( is_readable( $file ) ) {
			require $file;
		}
	}
);

require_once AT_PATH . 'src/functions.php';

\Amministrazione_Trasparente\Core\Plugin::instance()->boot();
