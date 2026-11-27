<?php
/**
 * Collegamento pagina -> sezioni: metabox sulla pagina e aggancio al contenuto.
 *
 * Non richiede shortcode ne' page builder: la pagina dichiara quali sezioni mostrare
 * e il plugin aggiunge l'elenco prima o dopo il contenuto.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Metabox "Elenco bandi" sulle pagine.
 */
class PageBinding {

	const NONCE_ACTION = 'at_page_bandi_save';
	const NONCE_FIELD  = 'at_page_bandi_nonce';

	const META_ATTIVO     = '_at_bandi_attivo';
	const META_SEZIONI    = '_at_bandi_sezioni';
	const META_CONFIG     = '_at_bandi_config';
	const META_KEY        = '_at_section_key';
	const META_GRUPPO     = '_at_gruppo';
	const META_ALBERO_POS = '_at_albero_pos';

	/**
	 * Aggancia gli hook.
	 *
	 * @return void
	 */
	public function register() {
		add_action( 'add_meta_boxes_page', array( $this, 'add' ) );
		add_action( 'save_post_page', array( $this, 'save' ) );
		add_filter( 'the_content', array( $this, 'append' ), 20 );
	}

	/**
	 * Impostazioni predefinite del box.
	 *
	 * @return array
	 */
	public static function default_config() {
		return array(
			'children'     => 1,
			'filtro_anno'  => 1,
			'anno_default' => 'tutti',
			'anno_fisso'   => '',
			'posizione'    => 'dopo',
			'per_page'     => 20,
			'colonne'      => array( 'cig', 'data', 'bdncp' ),
			'vuoto'        => '',
		);
	}

	/**
	 * Aggiunge il box.
	 *
	 * @return void
	 */
	public function add() {
		add_meta_box( 'at-page-bandi', __( 'Elenco bandi (trasparenza)', 'amministrazione-trasparente' ), array( $this, 'render' ), 'page', 'normal', 'default' );
	}

	/**
	 * Disegna il box.
	 *
	 * @param \WP_Post $post Pagina.
	 * @return void
	 */
	public function render( $post ) {
		wp_nonce_field( self::NONCE_ACTION, self::NONCE_FIELD );
		$attivo  = (bool) get_post_meta( $post->ID, self::META_ATTIVO, true );
		$sel     = (array) get_post_meta( $post->ID, self::META_SEZIONI, true );
		$cfg     = wp_parse_args( (array) get_post_meta( $post->ID, self::META_CONFIG, true ), self::default_config() );
		$cols    = (array) $cfg['colonne'];
		$colonne = array(
			'cig'   => __( 'CIG', 'amministrazione-trasparente' ),
			'data'  => __( 'Data di pubblicazione', 'amministrazione-trasparente' ),
			'bdncp' => __( 'Link BDNCP', 'amministrazione-trasparente' ),
		);
		?>
		<p><label><input type="checkbox" name="at_attivo" value="1" <?php checked( $attivo ); ?>> <strong><?php esc_html_e( 'Mostra l\'elenco dei bandi in questa pagina', 'amministrazione-trasparente' ); ?></strong></label></p>

		<p><label><input type="checkbox" name="at_gruppo" value="1" <?php checked( (bool) get_post_meta( $post->ID, self::META_GRUPPO, true ) ); ?>> <?php esc_html_e( 'Mostra l\'albero delle pagine figlie', 'amministrazione-trasparente' ); ?></label>
			<select name="at_albero_pos">
				<option value="dopo" <?php selected( 'prima' !== get_post_meta( $post->ID, self::META_ALBERO_POS, true ), true ); ?>><?php esc_html_e( 'dopo il contenuto', 'amministrazione-trasparente' ); ?></option>
				<option value="prima" <?php selected( get_post_meta( $post->ID, self::META_ALBERO_POS, true ), 'prima' ); ?>><?php esc_html_e( 'prima del contenuto', 'amministrazione-trasparente' ); ?></option>
			</select></p>

		<p><strong><?php esc_html_e( 'Sezioni (nessuna = tutti i bandi)', 'amministrazione-trasparente' ); ?></strong></p>
		<div style="max-height:220px;overflow:auto;border:1px solid #ddd;padding:6px 10px">
			<?php foreach ( Sections::all() as $key => $s ) : ?>
				<label style="display:block;margin-left:<?php echo esc_attr( (string) ( Sections::depth( $key ) * 18 ) ); ?>px">
					<input type="checkbox" name="at_sezioni[]" value="<?php echo esc_attr( $key ); ?>" <?php checked( in_array( $key, $sel, true ) ); ?>>
					<?php echo esc_html( $s['titolo'] ); ?>
				</label>
			<?php endforeach; ?>
		</div>

		<p><label><input type="checkbox" name="at_children" value="1" <?php checked( ! empty( $cfg['children'] ) ); ?>> <?php esc_html_e( 'Includi le sotto-sezioni', 'amministrazione-trasparente' ); ?></label></p>
		<p><label><input type="checkbox" name="at_filtro_anno" value="1" <?php checked( ! empty( $cfg['filtro_anno'] ) ); ?>> <?php esc_html_e( 'Mostra il filtro per anno di pubblicazione', 'amministrazione-trasparente' ); ?></label></p>

		<p>
			<label><?php esc_html_e( 'Anno predefinito', 'amministrazione-trasparente' ); ?>
				<select name="at_anno_default">
					<option value="tutti" <?php selected( $cfg['anno_default'], 'tutti' ); ?>><?php esc_html_e( 'Tutti gli anni', 'amministrazione-trasparente' ); ?></option>
					<option value="corrente" <?php selected( $cfg['anno_default'], 'corrente' ); ?>><?php esc_html_e( 'Anno corrente', 'amministrazione-trasparente' ); ?></option>
					<option value="fisso" <?php selected( $cfg['anno_default'], 'fisso' ); ?>><?php esc_html_e( 'Anno fisso', 'amministrazione-trasparente' ); ?></option>
				</select>
			</label>
			<label><?php esc_html_e( 'Anno fisso', 'amministrazione-trasparente' ); ?>
				<input type="number" name="at_anno_fisso" min="2000" max="2100" value="<?php echo esc_attr( (string) $cfg['anno_fisso'] ); ?>" style="width:6em">
			</label>
		</p>

		<p>
			<label><?php esc_html_e( 'Posizione rispetto al testo', 'amministrazione-trasparente' ); ?>
				<select name="at_posizione">
					<option value="dopo" <?php selected( $cfg['posizione'], 'dopo' ); ?>><?php esc_html_e( 'Dopo il contenuto', 'amministrazione-trasparente' ); ?></option>
					<option value="prima" <?php selected( $cfg['posizione'], 'prima' ); ?>><?php esc_html_e( 'Prima del contenuto', 'amministrazione-trasparente' ); ?></option>
				</select>
			</label>
			<label><?php esc_html_e( 'Elementi per pagina', 'amministrazione-trasparente' ); ?>
				<input type="number" name="at_per_page" min="1" max="100" value="<?php echo esc_attr( (string) $cfg['per_page'] ); ?>" style="width:5em">
			</label>
		</p>

		<p><strong><?php esc_html_e( 'Colonne', 'amministrazione-trasparente' ); ?></strong>
			<?php foreach ( $colonne as $ck => $cl ) : ?>
				<label style="margin-left:1em"><input type="checkbox" name="at_colonne[]" value="<?php echo esc_attr( $ck ); ?>" <?php checked( in_array( $ck, $cols, true ) ); ?>> <?php echo esc_html( $cl ); ?></label>
			<?php endforeach; ?>
		</p>

		<p><label for="at_vuoto"><strong><?php esc_html_e( 'Testo se non ci sono bandi', 'amministrazione-trasparente' ); ?></strong></label><br>
			<textarea id="at_vuoto" name="at_vuoto" rows="3" class="widefat"><?php echo esc_textarea( (string) $cfg['vuoto'] ); ?></textarea><br>
			<span class="description"><?php esc_html_e( 'Qui va l\'eventuale dicitura di non ricorrenza, solo dopo conferma dell\'ASL.', 'amministrazione-trasparente' ); ?></span>
		</p>
		<?php
	}

	/**
	 * Salva le impostazioni.
	 *
	 * @param int $post_id ID.
	 * @return void
	 */
	public function save( $post_id ) {
		if ( ! isset( $_POST[ self::NONCE_FIELD ] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST[ self::NONCE_FIELD ] ) ), self::NONCE_ACTION ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		update_post_meta( $post_id, self::META_ATTIVO, empty( $_POST['at_attivo'] ) ? 0 : 1 );
		update_post_meta( $post_id, self::META_GRUPPO, empty( $_POST['at_gruppo'] ) ? 0 : 1 );
		update_post_meta( $post_id, self::META_ALBERO_POS, ( isset( $_POST['at_albero_pos'] ) && 'prima' === sanitize_key( wp_unslash( $_POST['at_albero_pos'] ) ) ) ? 'prima' : 'dopo' );

		$valid = array_keys( Sections::all() );
		$sel   = isset( $_POST['at_sezioni'] ) ? array_map( 'sanitize_key', (array) wp_unslash( $_POST['at_sezioni'] ) ) : array();
		update_post_meta( $post_id, self::META_SEZIONI, array_values( array_intersect( $sel, $valid ) ) );

		$anno_default = isset( $_POST['at_anno_default'] ) ? sanitize_key( wp_unslash( $_POST['at_anno_default'] ) ) : 'tutti';
		$anno_default = in_array( $anno_default, array( 'tutti', 'corrente', 'fisso' ), true ) ? $anno_default : 'tutti';
		$colonne      = isset( $_POST['at_colonne'] ) ? array_values( array_intersect( array_map( 'sanitize_key', (array) wp_unslash( $_POST['at_colonne'] ) ), array( 'cig', 'data', 'bdncp' ) ) ) : array();
		$anno_fisso   = isset( $_POST['at_anno_fisso'] ) ? absint( wp_unslash( $_POST['at_anno_fisso'] ) ) : 0;

		update_post_meta(
			$post_id,
			self::META_CONFIG,
			array(
				'children'     => empty( $_POST['at_children'] ) ? 0 : 1,
				'filtro_anno'  => empty( $_POST['at_filtro_anno'] ) ? 0 : 1,
				'anno_default' => $anno_default,
				'anno_fisso'   => ( $anno_fisso >= 2000 && $anno_fisso <= 2100 ) ? $anno_fisso : '',
				'posizione'    => ( isset( $_POST['at_posizione'] ) && 'prima' === sanitize_key( wp_unslash( $_POST['at_posizione'] ) ) ) ? 'prima' : 'dopo',
				'per_page'     => isset( $_POST['at_per_page'] ) ? max( 1, min( 100, absint( wp_unslash( $_POST['at_per_page'] ) ) ) ) : 20,
				'colonne'      => $colonne,
				'vuoto'        => isset( $_POST['at_vuoto'] ) ? sanitize_textarea_field( wp_unslash( $_POST['at_vuoto'] ) ) : '',
			)
		);
	}

	/**
	 * Argomenti per il renderer a partire dai meta della pagina.
	 *
	 * @param int $post_id Pagina.
	 * @return array
	 */
	public static function render_args( $post_id ) {
		$cfg  = wp_parse_args( (array) get_post_meta( $post_id, self::META_CONFIG, true ), self::default_config() );
		$anno = $cfg['anno_default'];
		if ( 'fisso' === $anno ) {
			$anno = $cfg['anno_fisso'] ? (string) $cfg['anno_fisso'] : 'tutti';
		}
		return array(
			'sezioni'      => (array) get_post_meta( $post_id, self::META_SEZIONI, true ),
			'children'     => ! empty( $cfg['children'] ),
			'filtro_anno'  => ! empty( $cfg['filtro_anno'] ),
			'anno_default' => $anno,
			'per_page'     => (int) $cfg['per_page'],
			'colonne'      => (array) $cfg['colonne'],
			'vuoto'        => (string) $cfg['vuoto'],
			'instance'     => 'p' . $post_id,
			'caption'      => get_the_title( $post_id ),
		);
	}

	/**
	 * Aggiunge l'elenco al contenuto della pagina principale.
	 *
	 * @param string $content Contenuto.
	 * @return string
	 */
	public function append( $content ) {
		if ( is_admin() || ! is_singular( 'page' ) || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		$id = (int) get_the_ID();
		if ( (int) get_queried_object_id() !== $id ) {
			return $content;
		}

		$key = (string) get_post_meta( $id, self::META_KEY, true );
		if ( '' !== $key && Sections::get( $key ) ) {
			return Layout::section_page( $id, $key, $content );
		}

		$tree     = '';
		$tree_pos = 'prima' === get_post_meta( $id, self::META_ALBERO_POS, true ) ? 'prima' : 'dopo';
		if ( get_post_meta( $id, self::META_GRUPPO, true ) ) {
			$tree = Layout::landing();
		}

		$html = '';
		$pos  = 'dopo';
		if ( get_post_meta( $id, self::META_ATTIVO, true ) ) {
			$html = Renderer::render( self::render_args( $id ) );
			$cfg  = wp_parse_args( (array) get_post_meta( $id, self::META_CONFIG, true ), self::default_config() );
			$pos  = 'prima' === $cfg['posizione'] ? 'prima' : 'dopo';
		}

		$before = ( 'prima' === $tree_pos ? $tree : '' ) . ( 'prima' === $pos ? $html : '' );
		$after  = ( 'dopo' === $tree_pos ? $tree : '' ) . ( 'dopo' === $pos ? $html : '' );

		return $before . $content . $after;
	}

	/**
	 * Albero delle pagine figlie pubblicate.
	 *
	 * Le pagine del plugin seguono l'ordine della configurazione; tutte le altre
	 * (es. la "Gestione bandi" pre-esistente) vengono dopo, per titolo. Nessuna pagina viene modificata.
	 *
	 * @param int $parent_id Pagina padre.
	 * @param int $depth     Profondita' massima.
	 * @return string
	 */
	public static function tree( $parent_id, $depth = 3 ) {
		if ( $depth < 1 ) {
			return '';
		}
		$kids = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_parent'    => (int) $parent_id,
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);
		if ( ! $kids ) {
			return '';
		}

		$order = array_flip( array_keys( Sections::all() ) );
		usort(
			$kids,
			static function ( $a, $b ) use ( $order ) {
				$ka = (string) get_post_meta( $a->ID, self::META_KEY, true );
				$kb = (string) get_post_meta( $b->ID, self::META_KEY, true );
				$oa = isset( $order[ $ka ] ) ? $order[ $ka ] : PHP_INT_MAX;
				$ob = isset( $order[ $kb ] ) ? $order[ $kb ] : PHP_INT_MAX;
				return $oa === $ob ? strcasecmp( $a->post_title, $b->post_title ) : $oa <=> $ob;
			}
		);

		$out = '<ul class="at-albero">';
		foreach ( $kids as $kid ) {
			$out .= '<li><a href="' . esc_url( get_permalink( $kid ) ) . '">' . esc_html( get_the_title( $kid ) ) . '</a>' . self::tree( $kid->ID, $depth - 1 ) . '</li>';
		}
		return $out . '</ul>';
	}
}
