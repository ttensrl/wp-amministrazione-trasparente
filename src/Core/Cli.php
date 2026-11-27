<?php
/**
 * Comandi WP-CLI del modulo Bandi.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Core;

use Amministrazione_Trasparente\Modules\Bandi\PageBinding;
use Amministrazione_Trasparente\Modules\Bandi\Sections;
use Amministrazione_Trasparente\Modules\Bandi\Seeder;

defined( 'ABSPATH' ) || exit;

/**
 * Gestione riproducibile di termini e pagine. Tutto idempotente e solo additivo.
 */
class Cli {

	/**
	 * Crea i termini mancanti della tassonomia "Sezione trasparenza".
	 *
	 * ## OPTIONS
	 *
	 * [--dry-run]
	 * : Mostra cosa verrebbe creato senza scrivere.
	 *
	 * @subcommand seed
	 *
	 * @param array $args       Argomenti posizionali.
	 * @param array $assoc_args Opzioni.
	 * @return void
	 */
	public function seed( $args, $assoc_args ) {
		$dry    = ! empty( $assoc_args['dry-run'] );
		$report = Seeder::run( $dry );
		\WP_CLI::log( sprintf( '%s: %d da creare/creati, %d già presenti.', $dry ? 'DRY-RUN' : 'Fatto', count( $report['created'] ), count( $report['existing'] ) ) );
		foreach ( $report['created'] as $k ) {
			\WP_CLI::log( '  + ' . $k );
		}
		foreach ( $report['errors'] as $e ) {
			\WP_CLI::warning( $e );
		}
	}

	/**
	 * Crea le pagine dell'albero (una per sezione/obbligo) sotto una pagina radice.
	 *
	 * Non modifica pagine esistenti: se una pagina con la stessa chiave esiste, la salta.
	 *
	 * ## OPTIONS
	 *
	 * [--parent=<id|percorso>]
	 * : Pagina radice (ID o percorso). Default: amministrazione-trasparente/bandi-di-gara-e-contratti
	 *
	 * [--status=<stato>]
	 * : Stato delle pagine create. Default: draft.
	 *
	 * [--template=<file>]
	 * : Template di pagina delle pagine create (es. elementor_header_footer, il template usato dalle pagine attuali del sito). Default: quello del tema.
	 *
	 * [--dry-run]
	 * : Mostra cosa verrebbe creato senza scrivere.
	 *
	 * @subcommand pages
	 *
	 * @param array $args       Argomenti posizionali.
	 * @param array $assoc_args Opzioni.
	 * @return void
	 */
	public function pages( $args, $assoc_args ) {
		$dry    = ! empty( $assoc_args['dry-run'] );
		$status = isset( $assoc_args['status'] ) ? sanitize_key( $assoc_args['status'] ) : 'draft';
		if ( ! in_array( $status, array( 'draft', 'pending', 'publish', 'private' ), true ) ) {
			\WP_CLI::error( 'Stato non valido.' );
		}

		$template = isset( $assoc_args['template'] ) ? sanitize_text_field( $assoc_args['template'] ) : '';
		$root_arg = isset( $assoc_args['parent'] ) ? $assoc_args['parent'] : 'amministrazione-trasparente/bandi-di-gara-e-contratti';
		$root     = is_numeric( $root_arg ) ? get_post( (int) $root_arg ) : get_page_by_path( $root_arg );
		if ( ! $root || 'page' !== $root->post_type ) {
			\WP_CLI::error( 'Pagina radice non trovata: ' . $root_arg );
		}

		$ids = array();
		foreach ( Sections::all() as $key => $s ) {
			$existing = $this->find_page( $key );
			if ( $existing ) {
				$ids[ $key ] = $existing;
				\WP_CLI::log( sprintf( '= %s (già presente: #%d)', $key, $existing ) );
				continue;
			}

			$parent_id = empty( $s['parent'] ) ? (int) $root->ID : ( isset( $ids[ $s['parent'] ] ) ? (int) $ids[ $s['parent'] ] : (int) $root->ID );
			$is_group  = ! empty( Sections::children( $key ) );

			if ( $dry ) {
				\WP_CLI::log( sprintf( '+ %s "%s" (figlia di #%d)', $key, $s['titolo'], $parent_id ) );
				continue;
			}

			$post_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => $status,
					'post_title'   => $s['titolo'],
					'post_parent'  => $parent_id,
					'post_content' => $this->intro( $s ),
					'meta_input'   => array(
						PageBinding::META_KEY     => $key,
						PageBinding::META_ATTIVO  => $is_group ? 0 : 1,
						PageBinding::META_SEZIONI => array( $key ),
						PageBinding::META_GRUPPO  => $is_group ? 1 : 0,
						'_wp_page_template'       => '' !== $template ? $template : 'default',
					),
				),
				true
			);
			if ( is_wp_error( $post_id ) ) {
				\WP_CLI::warning( $key . ': ' . $post_id->get_error_message() );
				continue;
			}
			$ids[ $key ] = $post_id;
			\WP_CLI::log( sprintf( '+ %s -> #%d (%s)', $key, $post_id, get_permalink( $post_id ) ) );
		}
		\WP_CLI::success( $dry ? 'Dry-run completato.' : 'Pagine create.' );
	}

	/**
	 * Mostra (o nasconde) l'albero delle pagine figlie su una pagina esistente.
	 *
	 * Modifica solo i meta del plugin della pagina indicata, mai il suo contenuto.
	 *
	 * ## OPTIONS
	 *
	 * <pagina>
	 * : ID o percorso della pagina.
	 *
	 * [--position=<prima|dopo>]
	 * : Posizione rispetto al contenuto. Default: dopo.
	 *
	 * [--off]
	 * : Disattiva l'albero.
	 *
	 * @subcommand tree
	 *
	 * @param array $args       Argomenti posizionali.
	 * @param array $assoc_args Opzioni.
	 * @return void
	 */
	public function tree( $args, $assoc_args ) {
		$page = is_numeric( $args[0] ) ? get_post( (int) $args[0] ) : get_page_by_path( $args[0] );
		if ( ! $page || 'page' !== $page->post_type ) {
			\WP_CLI::error( 'Pagina non trovata.' );
		}
		if ( ! empty( $assoc_args['off'] ) ) {
			delete_post_meta( $page->ID, PageBinding::META_GRUPPO );
			delete_post_meta( $page->ID, PageBinding::META_ALBERO_POS );
			\WP_CLI::success( sprintf( 'Albero disattivato su #%d.', $page->ID ) );
			return;
		}
		$pos = ( isset( $assoc_args['position'] ) && 'prima' === $assoc_args['position'] ) ? 'prima' : 'dopo';
		update_post_meta( $page->ID, PageBinding::META_GRUPPO, 1 );
		update_post_meta( $page->ID, PageBinding::META_ALBERO_POS, $pos );
		\WP_CLI::success( sprintf( 'Albero attivo su #%d (%s il contenuto).', $page->ID, $pos ) );
	}

	/**
	 * Mostra lo stato di termini e pagine.
	 *
	 * @subcommand status
	 *
	 * @param array $args       Argomenti posizionali.
	 * @param array $assoc_args Opzioni.
	 * @return void
	 */
	public function status( $args, $assoc_args ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter
		$rows = array();
		foreach ( Sections::all() as $key => $s ) {
			$tid    = Sections::term_id( $key );
			$pid    = $this->find_page( $key );
			$rows[] = array(
				'chiave'  => $key,
				'termine' => $tid ? $tid : '-',
				'pagina'  => $pid ? $pid : '-',
				'titolo'  => $s['titolo'],
			);
		}
		\WP_CLI\Utils\format_items( 'table', $rows, array( 'chiave', 'termine', 'pagina', 'titolo' ) );
	}

	/**
	 * Cerca la pagina legata a una chiave.
	 *
	 * @param string $key Chiave sezione.
	 * @return int
	 */
	private function find_page( $key ) {
		$q = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => PageBinding::META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'meta_value'     => $key, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
			)
		);
		return $q ? (int) $q[0] : 0;
	}

	/**
	 * Testo introduttivo della pagina, solo da dati di configurazione.
	 *
	 * @param array $s Sezione.
	 * @return string
	 */
	private function intro( array $s ) {
		$out = '';
		if ( ! empty( $s['contenuto'] ) ) {
			$out .= '<p><strong>Cosa si pubblica:</strong> ' . esc_html( $s['contenuto'] ) . '</p>';
		}
		if ( ! empty( $s['rif'] ) ) {
			$out .= '<p><strong>Riferimento normativo:</strong> ' . esc_html( $s['rif'] ) . '</p>';
		}
		if ( ! empty( $s['agg'] ) ) {
			$out .= '<p><strong>Aggiornamento:</strong> ' . esc_html( $s['agg'] ) . '</p>';
		}
		if ( ! empty( $s['nota'] ) ) {
			$out .= '<p>' . esc_html( $s['nota'] ) . '</p>';
		}
		return $out;
	}
}
