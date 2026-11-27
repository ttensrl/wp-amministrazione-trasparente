<?php
/**
 * Comandi WP-CLI del modulo Amministrazione trasparente.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Trasparenza;

defined( 'ABSPATH' ) || exit;

/**
 * Popolamento delle sotto-sezioni.
 */
class Cli {

	/**
	 * Crea le pagine mancanti delle sotto-sezioni ANAC sotto la pagina radice.
	 *
	 * Idempotente e additivo: non modifica pagine esistenti.
	 *
	 * ## OPTIONS
	 *
	 * [--parent=<id|percorso>]
	 * : Pagina radice. Default: amministrazione-trasparente
	 *
	 * [--status=<stato>]
	 * : Stato delle pagine create (draft|publish). Default: draft.
	 *
	 * [--dry-run]
	 * : Mostra cosa verrebbe creato.
	 *
	 * @subcommand pages
	 *
	 * @param array $args       Argomenti.
	 * @param array $assoc_args Opzioni.
	 * @return void
	 */
	public function pages( $args, $assoc_args ) {
		$status = isset( $assoc_args['status'] ) ? sanitize_key( $assoc_args['status'] ) : 'draft';
		if ( ! in_array( $status, array( 'draft', 'publish' ), true ) ) {
			\WP_CLI::error( 'Stato non valido (draft|publish).' );
		}
		$root_arg = isset( $assoc_args['parent'] ) ? $assoc_args['parent'] : 'amministrazione-trasparente';
		$root     = is_numeric( $root_arg ) ? get_post( (int) $root_arg ) : get_page_by_path( $root_arg );
		if ( ! $root || 'page' !== $root->post_type ) {
			\WP_CLI::error( 'Pagina radice non trovata: ' . $root_arg );
		}
		$st = Pages::populate(
			(int) $root->ID,
			$status,
			! empty( $assoc_args['dry-run'] ),
			static function ( $line ) {
				\WP_CLI::log( $line );
			}
		);
		\WP_CLI::success( sprintf( 'Create: %d, collegate: %d, già presenti: %d.', $st['created'], $st['linked'], $st['existing'] ) );
	}
}
