<?php
/**
 * Impaginazione delle pagine di sezione e della pagina indice.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Pagina di sezione (menu laterale, intestazione, elenco) e pagina indice a card.
 */
class Layout {

	/**
	 * Testi fissi.
	 *
	 * @param string $key Chiave.
	 * @return mixed
	 */
	public static function text( $key ) {
		static $t = null;
		if ( null === $t ) {
			$t = (array) apply_filters( 'at_bandi_testi', require AT_PATH . 'config/testi.php' );
		}
		return isset( $t[ $key ] ) ? $t[ $key ] : '';
	}

	/**
	 * Mappa chiave -> ID delle pagine pubblicate del plugin.
	 *
	 * @return array<string,int>
	 */
	public static function pages_map() {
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
					'meta_key'       => PageBinding::META_KEY, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				)
			);
			foreach ( $ids as $pid ) {
				$map[ (string) get_post_meta( $pid, PageBinding::META_KEY, true ) ] = (int) $pid;
			}
		}
		return $map;
	}

	/**
	 * Titolo breve di una sezione.
	 *
	 * @param string $key Chiave.
	 * @return string
	 */
	public static function label( $key ) {
		$s = Sections::get( $key );
		if ( ! $s ) {
			return '';
		}
		return isset( $s['breve'] ) ? $s['breve'] : $s['titolo'];
	}

	/**
	 * Pagina radice (la piu' vicina tra gli antenati senza chiave di sezione).
	 *
	 * @param int $post_id Pagina.
	 * @return int
	 */
	public static function root_id( $post_id ) {
		foreach ( get_post_ancestors( $post_id ) as $anc ) {
			if ( ! get_post_meta( $anc, PageBinding::META_KEY, true ) ) {
				return (int) $anc;
			}
		}
		return 0;
	}

	/**
	 * Briciole di pane.
	 *
	 * @param int $post_id Pagina.
	 * @return array<int,array{0:string,1:string}>
	 */
	public static function breadcrumbs( $post_id ) {
		$out   = array( array( __( 'Home', 'amministrazione-trasparente' ), home_url( '/' ) ) );
		$chain = array_reverse( get_post_ancestors( $post_id ) );
		foreach ( $chain as $anc ) {
			$out[] = array( get_the_title( $anc ), get_permalink( $anc ) );
		}
		$out[] = array( get_the_title( $post_id ), '' );
		return $out;
	}

	/**
	 * Menu laterale.
	 *
	 * @param int    $root_id     Pagina radice.
	 * @param string $current_key Chiave della sezione corrente.
	 * @return string
	 */
	public static function sidebar( $root_id, $current_key ) {
		$map  = self::pages_map();
		$path = array();
		$k    = $current_key;
		while ( $k ) {
			$path[ $k ] = true;
			$s          = Sections::get( $k );
			$k          = $s && ! empty( $s['parent'] ) ? $s['parent'] : '';
		}

		$out  = '<nav class="at-nav" aria-label="' . esc_attr__( 'Sezioni di Bandi di gara e contratti', 'amministrazione-trasparente' ) . '">';
		$out .= '<a class="at-nav__root" href="' . esc_url( get_permalink( $root_id ) ) . '">' . esc_html( get_the_title( $root_id ) ) . '</a>';
		$out .= self::sidebar_level( null, $map, $path, $current_key, 0 );

		$arch = '';
		foreach ( (array) self::text( 'archivio' ) as $slug => $def ) {
			$page = get_page_by_path( self::path_for( $root_id, $slug ) );
			if ( $page && 'publish' === $page->post_status ) {
				$arch .= '<li><a class="at-nav__link" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( $def['label'] ) . '</a></li>';
			}
		}
		if ( $arch ) {
			$out .= '<ul class="at-nav__list at-nav__list--archivio">' . $arch . '</ul>';
		}
		return $out . '</nav>';
	}

	/**
	 * Percorso di una pagina figlia della radice.
	 *
	 * @param int    $root_id ID radice.
	 * @param string $slug    Slug.
	 * @return string
	 */
	private static function path_for( $root_id, $slug ) {
		return trim( (string) wp_parse_url( get_permalink( $root_id ), PHP_URL_PATH ), '/' ) . '/' . $slug;
	}

	/**
	 * Un livello del menu laterale.
	 *
	 * @param string|null $parent_key Chiave del genitore.
	 * @param array       $map     Mappa chiave -> ID.
	 * @param array       $path    Chiavi nel ramo della sezione corrente.
	 * @param string      $current Chiave corrente.
	 * @param int         $depth   Profondita'.
	 * @return string
	 */
	private static function sidebar_level( $parent_key, array $map, array $path, $current, $depth ) {
		$kids = Sections::children( $parent_key );
		if ( ! $kids ) {
			return '';
		}
		$out = '<ul class="at-nav__list at-nav__list--d' . (int) $depth . '">';
		foreach ( $kids as $key ) {
			$cls   = 'at-nav__link' . ( $key === $current ? ' is-current' : '' ) . ( isset( $path[ $key ] ) && $key !== $current ? ' is-ancestor' : '' );
			$label = esc_html( self::label( $key ) );
			$attr  = $key === $current ? ' aria-current="page"' : '';
			$out  .= '<li>' . ( isset( $map[ $key ] ) ? '<a class="' . esc_attr( $cls ) . '" href="' . esc_url( get_permalink( $map[ $key ] ) ) . '"' . $attr . '>' . $label . '</a>' : '<span class="' . esc_attr( $cls ) . '">' . $label . '</span>' );
			if ( isset( $path[ $key ] ) || 0 === $depth ) {
				// Si espandono solo i rami che contengono la pagina corrente (e il primo livello se e' un contenitore di fasi).
				if ( isset( $path[ $key ] ) ) {
					$out .= self::sidebar_level( $key, $map, $path, $current, $depth + 1 );
				}
			}
			$out .= '</li>';
		}
		return $out . '</ul>';
	}

	/**
	 * Elementi di contorno che il plugin disegna in una pagina di sezione.
	 *
	 * Un tema che ha gia' breadcrumb e menu laterale li disattiva:
	 * add_filter( 'at_bandi_layout', fn( $l ) => array_merge( $l, array( 'breadcrumb' => false, 'sidebar' => false ) ) );
	 *
	 * @return array{breadcrumb:bool,sidebar:bool,title:bool}
	 */
	public static function layout() {
		$l = (array) apply_filters(
			'at_bandi_layout',
			array(
				'breadcrumb' => true,
				'sidebar'    => true,
				'title'      => true,
			)
		);
		return array(
			'breadcrumb' => ! isset( $l['breadcrumb'] ) || (bool) $l['breadcrumb'],
			'sidebar'    => ! isset( $l['sidebar'] ) || (bool) $l['sidebar'],
			'title'      => ! isset( $l['title'] ) || (bool) $l['title'],
		);
	}

	/**
	 * Pagina di sezione.
	 *
	 * @param int    $id      Pagina.
	 * @param string $key     Chiave sezione.
	 * @param string $content Contenuto della pagina.
	 * @return string
	 */
	public static function section_page( $id, $key, $content ) {
		$s      = Sections::get( $key );
		$root   = self::root_id( $id );
		$layout = self::layout();

		$eyebrow = array();
		if ( $root ) {
			$eyebrow[] = get_the_title( $root );
		}
		if ( ! empty( $s['parent'] ) ) {
			$eyebrow[] = self::label( $s['parent'] );
		}

		$back = array();
		if ( ! empty( $s['parent'] ) && isset( self::pages_map()[ $s['parent'] ] ) ) {
			$back = array( self::label( $s['parent'] ), get_permalink( self::pages_map()[ $s['parent'] ] ) );
		} elseif ( $root ) {
			$back = array( get_the_title( $root ), get_permalink( $root ) );
		}

		$elenco  = '';
		$updated = '';
		$attivo  = (bool) get_post_meta( $id, PageBinding::META_ATTIVO, true );
		if ( $attivo ) {
			$args            = PageBinding::render_args( $id );
			$args['caption'] = __( 'Procedure di affidamento', 'amministrazione-trasparente' );
			$elenco          = Renderer::render( $args );
			$sel             = Sections::term_ids( (array) $args['sezioni'] );
			$last            = Query::last_update( $sel, ! empty( $args['children'] ) );
			$updated         = $last ? get_date_from_gmt( $last, 'd/m/Y' ) : '';
		}

		$meta = array();
		if ( ! empty( $s['rif'] ) ) {
			$meta[ __( 'Riferimento normativo', 'amministrazione-trasparente' ) ] = $s['rif'];
		}
		if ( ! empty( $s['agg'] ) ) {
			$meta[ __( 'Aggiornamento', 'amministrazione-trasparente' ) ] = $s['agg'];
		}
		if ( $updated ) {
			$meta[ __( 'Ultimo aggiornamento', 'amministrazione-trasparente' ) ] = $updated;
		}

		$children = array();
		if ( Sections::children( $key ) ) {
			$map = self::pages_map();
			foreach ( Sections::children( $key ) as $ck ) {
				$cs         = Sections::get( $ck );
				$children[] = array(
					'title' => self::label( $ck ),
					'url'   => isset( $map[ $ck ] ) ? get_permalink( $map[ $ck ] ) : '',
					'rif'   => isset( $cs['rif'] ) ? $cs['rif'] : '',
				);
			}
		}

		ob_start();
		Templates::load(
			'pagina-sezione.php',
			array(
				'breadcrumbs' => $layout['breadcrumb'] ? self::breadcrumbs( $id ) : array(),
				'sidebar'     => $root && $layout['sidebar'] ? self::sidebar( $root, $key ) : '',
				'eyebrow'     => implode( ' · ', $eyebrow ),
				'title'       => $layout['title'] ? get_the_title( $id ) : '',
				'meta'        => $meta,
				'lead'        => isset( $s['contenuto'] ) ? $s['contenuto'] : '',
				'nota'        => isset( $s['nota'] ) ? $s['nota'] : '',
				'content'     => $content,
				'elenco'      => $elenco,
				'children'    => $children,
				'back'        => $back,
			)
		);
		wp_enqueue_style( 'at-bandi' );
		return (string) ob_get_clean();
	}

	/**
	 * Pagina indice a card (da anteporre al contenuto della pagina radice).
	 *
	 * @return string
	 */
	public static function landing() {
		$map    = self::pages_map();
		$groups = array();
		foreach ( Sections::children( null ) as $gk ) {
			$g     = Sections::get( $gk );
			$cards = array();
			foreach ( Sections::children( $gk ) as $ck ) {
				$c     = Sections::get( $ck );
				$links = array();
				$sub   = Sections::children( $ck );
				if ( $sub ) {
					foreach ( $sub as $lk ) {
						$links[] = array( self::label( $lk ), isset( $map[ $lk ] ) ? get_permalink( $map[ $lk ] ) : '' );
					}
					$cards[] = array(
						'title' => self::label( $ck ),
						'url'   => '',
						'rif'   => '',
						'links' => $links,
					);
				} else {
					$cards[] = array(
						'title' => self::label( $ck ),
						'url'   => isset( $map[ $ck ] ) ? get_permalink( $map[ $ck ] ) : '',
						'rif'   => isset( $c['rif'] ) ? $c['rif'] : '',
						'links' => array(),
					);
				}
			}
			$groups[] = array(
				'title' => self::label( $gk ),
				'sub'   => isset( $g['sotto'] ) ? $g['sotto'] : '',
				'cards' => $cards,
				'fasi'  => ! empty( $cards ) && ! empty( $cards[0]['links'] ),
			);
		}

		$archivio = array();
		$root     = (int) get_queried_object_id();
		foreach ( (array) self::text( 'archivio' ) as $slug => $def ) {
			$page = get_page_by_path( self::path_for( $root, $slug ) );
			if ( $page && 'publish' === $page->post_status ) {
				$archivio[] = array(
					'title' => preg_replace( '/\s*\(archivio\)\s*$/i', '', $def['label'] ),
					'url'   => get_permalink( $page ),
					'desc'  => $def['desc'],
				);
			}
		}

		ob_start();
		Templates::load(
			'indice.php',
			array(
				'intro'    => (string) self::text( 'landing_intro' ),
				'nota'     => (string) self::text( 'landing_nota' ),
				'groups'   => $groups,
				'archivio' => $archivio,
			)
		);
		wp_enqueue_style( 'at-bandi' );
		return (string) ob_get_clean();
	}
}
