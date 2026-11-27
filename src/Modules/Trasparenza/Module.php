<?php
/**
 * Modulo "Amministrazione trasparente": struttura delle sotto-sezioni ANAC (Allegato 1, delibera 1310/2016).
 *
 * Crea le pagine delle sotto-sezioni (comando WP-CLI o pagina Strumenti) e le rende navigabili
 * aggiungendo ai loro contenuti l'indice delle sotto-sezioni. Non tocca i contenuti esistenti.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Trasparenza;

use Amministrazione_Trasparente\Modules\Bandi\Layout;
use Amministrazione_Trasparente\Modules\Bandi\PageBinding;
use Amministrazione_Trasparente\Modules\Bandi\Templates;

defined( 'ABSPATH' ) || exit;

/**
 * Indice delle sotto-sezioni e strumento di popolamento.
 */
class Module {

	const NONCE_ACTION = 'at_ts_populate';

	/**
	 * Aggancia gli hook.
	 *
	 * @return void
	 */
	public function register() {
		add_filter( 'the_content', array( $this, 'append' ), 22 );
		add_action( 'admin_menu', array( $this, 'admin_menu' ) );
		add_action( 'admin_post_at_ts_populate', array( $this, 'handle_populate' ) );
	}

	/**
	 * Mappa chiave -> ID delle pagine collegate.
	 *
	 * @return array<string,int>
	 */
	private static function pages_map() {
		static $map = null;
		if ( null === $map ) {
			$map = array();
			$ids = get_posts(
				array(
					'post_type'      => 'page',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'no_found_rows'  => true,
					'meta_key'       => Pages::META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				)
			);
			foreach ( $ids as $pid ) {
				$map[ (string) get_post_meta( $pid, Pages::META_KEY, true ) ] = (int) $pid;
			}
		}
		return $map;
	}

	/**
	 * Aggiunge l'indice delle sotto-sezioni al contenuto delle pagine collegate.
	 *
	 * @param string $content Contenuto.
	 * @return string
	 */
	public function append( $content ) {
		if ( ! is_singular( 'page' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$id  = get_the_ID();
		$key = (string) get_post_meta( $id, Pages::META_KEY, true );
		if ( '' === $key || get_post_meta( $id, PageBinding::META_GRUPPO, true ) || get_post_meta( $id, PageBinding::META_KEY, true ) ) {
			return $content; // Pagine gestite dal modulo Bandi o non collegate.
		}

		$map   = self::pages_map();
		$cards = array();
		$has   = '' !== trim( wp_strip_all_tags( $content ) );

		if ( Structure::ROOT_KEY === $key ) {
			foreach ( Structure::tree() as $l1 ) {
				$links = array();
				foreach ( $l1['figli'] as $l2 ) {
					$links[] = array( $l2['titolo'], isset( $map[ $l2['key'] ] ) ? get_permalink( $map[ $l2['key'] ] ) : '' );
				}
				$cards[] = array(
					'title' => $l1['titolo'],
					'url'   => isset( $map[ $l1['key'] ] ) ? get_permalink( $map[ $l1['key'] ] ) : '',
					'links' => $links,
				);
			}
			$intro = (string) Layout::text( 'ts_intro' );
			$vuota = '';
		} else {
			$intro = '';
			foreach ( Structure::tree() as $l1 ) {
				if ( $l1['key'] === $key ) {
					foreach ( $l1['figli'] as $l2 ) {
						$cards[] = array(
							'title' => $l2['titolo'],
							'url'   => isset( $map[ $l2['key'] ] ) ? get_permalink( $map[ $l2['key'] ] ) : '',
							'links' => array(),
						);
					}
				}
			}
			$vuota = ( ! $has && ! $cards ) ? (string) Layout::text( 'ts_vuota' ) : '';
		}

		if ( ! $cards && '' === $vuota ) {
			return $content;
		}

		ob_start();
		Templates::load(
			'trasparenza-indice.php',
			array(
				'intro' => $intro,
				'cards' => $cards,
				'vuota' => $vuota,
			)
		);
		wp_enqueue_style( 'at-bandi' );
		return $content . ob_get_clean();
	}

	/**
	 * Voce di menu in Strumenti.
	 *
	 * @return void
	 */
	public function admin_menu() {
		add_management_page(
			__( 'Amministrazione trasparente', 'amministrazione-trasparente' ),
			__( 'Amministrazione trasparente', 'amministrazione-trasparente' ),
			'manage_options',
			'at-trasparenza',
			array( $this, 'render_admin' )
		);
	}

	/**
	 * Pagina di amministrazione: popolamento delle sotto-sezioni.
	 *
	 * @return void
	 */
	public function render_admin() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$done = isset( $_GET['at_done'] ) ? sanitize_text_field( wp_unslash( $_GET['at_done'] ) ) : '';
		// phpcs:enable
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Amministrazione trasparente', 'amministrazione-trasparente' ); ?></h1>
			<?php if ( '' !== $done ) : ?>
				<div class="notice notice-success"><p><?php echo esc_html( $done ); ?></p></div>
			<?php endif; ?>
			<p><?php esc_html_e( 'Crea le pagine delle sotto-sezioni previste dall\'Allegato 1 della delibera ANAC 1310/2016 sotto la pagina scelta. Le pagine già esistenti non vengono modificate né duplicate: se una pagina con lo stesso titolo esiste allo stesso percorso viene soltanto collegata.', 'amministrazione-trasparente' ); ?></p>
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="at_ts_populate">
				<?php wp_nonce_field( self::NONCE_ACTION ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="at_root"><?php esc_html_e( 'Pagina radice', 'amministrazione-trasparente' ); ?></label></th>
						<td>
						<?php
						wp_dropdown_pages(
							array(
								'name'              => 'at_root',
								'id'                => 'at_root',
								'show_option_none'  => esc_html__( '— scegli —', 'amministrazione-trasparente' ),
								'option_none_value' => '0',
							)
						); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped 
						?>
							</td>
					</tr>
					<tr>
						<th scope="row"><label for="at_status"><?php esc_html_e( 'Stato delle nuove pagine', 'amministrazione-trasparente' ); ?></label></th>
						<td>
							<select name="at_status" id="at_status">
								<option value="draft"><?php esc_html_e( 'Bozza', 'amministrazione-trasparente' ); ?></option>
								<option value="publish"><?php esc_html_e( 'Pubblicata', 'amministrazione-trasparente' ); ?></option>
							</select>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Crea le pagine mancanti', 'amministrazione-trasparente' ) ); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Gestione del form.
	 *
	 * @return void
	 */
	public function handle_populate() {
		check_admin_referer( self::NONCE_ACTION );
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Permessi insufficienti.', 'amministrazione-trasparente' ) );
		}
		$root   = isset( $_POST['at_root'] ) ? absint( $_POST['at_root'] ) : 0;
		$status = ( isset( $_POST['at_status'] ) && 'publish' === $_POST['at_status'] ) ? 'publish' : 'draft';
		$page   = $root ? get_post( $root ) : null;
		if ( ! $page || 'page' !== $page->post_type ) {
			wp_safe_redirect( add_query_arg( 'at_done', rawurlencode( __( 'Scegli una pagina radice.', 'amministrazione-trasparente' ) ), admin_url( 'tools.php?page=at-trasparenza' ) ) );
			exit;
		}
		$st  = Pages::populate( $root, $status );
		$msg = sprintf(
			/* translators: 1: pagine create, 2: collegate, 3: gia' presenti. */
			__( 'Pagine create: %1$d, collegate a pagine esistenti: %2$d, già presenti: %3$d.', 'amministrazione-trasparente' ),
			$st['created'],
			$st['linked'],
			$st['existing']
		);
		wp_safe_redirect( add_query_arg( 'at_done', rawurlencode( $msg ), admin_url( 'tools.php?page=at-trasparenza' ) ) );
		exit;
	}
}
