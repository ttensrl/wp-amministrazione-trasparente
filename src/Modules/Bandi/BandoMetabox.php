<?php
/**
 * Metabox "Dati bando" (CIG, CUP, link BDNCP) nella scheda del bando.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Campi opzionali: i bandi esistenti non vengono toccati finche' non si salvano.
 */
class BandoMetabox {

	const NONCE_ACTION = 'at_bando_save';
	const NONCE_FIELD  = 'at_bando_nonce';

	/**
	 * Aggancia gli hook.
	 *
	 * @return void
	 */
	public function register() {
		add_action( 'add_meta_boxes', array( $this, 'add' ) );
		add_action( 'save_post', array( $this, 'save' ) );
	}

	/**
	 * Aggiunge il box.
	 *
	 * @param string $post_type Tipo di contenuto.
	 * @return void
	 */
	public function add( $post_type = '' ) {
		if ( Module::post_type() !== $post_type ) {
			return;
		}
		add_meta_box( 'at-bando-dati', __( 'Dati bando (trasparenza)', 'amministrazione-trasparente' ), array( $this, 'render' ), Module::post_type(), 'side', 'default' );
	}

	/**
	 * Disegna il box.
	 *
	 * @param \WP_Post $post Post.
	 * @return void
	 */
	public function render( $post ) {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );
		$fields = array(
			'at_cig'        => array( __( 'CIG', 'amministrazione-trasparente' ), '' ),
			'at_cup'        => array( __( 'CUP', 'amministrazione-trasparente' ), '' ),
			'at_link_bdncp' => array( __( 'Link BDNCP (diretto al contratto)', 'amministrazione-trasparente' ), 'url' ),
		);
		foreach ( $fields as $key => $def ) {
			printf(
				'<p><label for="%1$s"><strong>%2$s</strong></label><br><input type="%3$s" class="widefat" id="%1$s" name="%1$s" value="%4$s"></p>',
				esc_attr( $key ),
				esc_html( $def[0] ),
				'url' === $def[1] ? 'url' : 'text',
				esc_attr( (string) get_post_meta( $post->ID, $key, true ) )
			);
		}
		echo '<p class="description">' . esc_html__( 'Il link BDNCP deve aprire direttamente i dati dello specifico contratto, non la home della piattaforma.', 'amministrazione-trasparente' ) . '</p>';
	}

	/**
	 * Salva i campi, solo se il form li ha inviati.
	 *
	 * @param int $post_id ID.
	 * @return void
	 */
	public function save( $post_id ) {
		if ( ! Module::is_bando( $post_id ) ) {
			return;
		}
		if ( ! isset( $_POST[ self::NONCE_FIELD ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_FIELD ] ) ), self::NONCE_ACTION ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$map = array(
			'at_cig'        => array( Fields::class, 'sanitize_cig' ),
			'at_cup'        => array( Fields::class, 'sanitize_cup' ),
			'at_link_bdncp' => array( Fields::class, 'sanitize_url' ),
		);
		foreach ( $map as $key => $cb ) {
			if ( ! isset( $_POST[ $key ] ) ) {
				continue;
			}
			$value = call_user_func( $cb, wp_unslash( $_POST[ $key ] ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			if ( '' === $value ) {
				delete_post_meta( $post_id, $key );
			} else {
				update_post_meta( $post_id, $key, $value );
			}
		}
	}
}
