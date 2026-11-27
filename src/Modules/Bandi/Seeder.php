<?php
/**
 * Popolamento idempotente dei termini della tassonomia.
 *
 * @package Amministrazione_Trasparente
 */

namespace Amministrazione_Trasparente\Modules\Bandi;

defined( 'ABSPATH' ) || exit;

/**
 * Crea i termini mancanti. Non modifica ne' cancella termini esistenti,
 * non assegna nessun termine ai bandi.
 */
class Seeder {

	/**
	 * Esegue il popolamento.
	 *
	 * @param bool $dry_run Se true non scrive nulla.
	 * @return array{created:string[],existing:string[],errors:string[]}
	 */
	public static function run( $dry_run = false ) {
		$report = array(
			'created'  => array(),
			'existing' => array(),
			'errors'   => array(),
		);

		if ( ! taxonomy_exists( Sections::TAXONOMY ) ) {
			$report['errors'][] = 'Tassonomia non registrata.';
			return $report;
		}

		foreach ( Sections::all() as $key => $section ) {
			if ( Sections::term_id( $key ) ) {
				$report['existing'][] = $key;
				continue;
			}
			if ( $dry_run ) {
				$report['created'][] = $key;
				continue;
			}

			$parent_id = 0;
			if ( ! empty( $section['parent'] ) ) {
				$parent_id = Sections::term_id( $section['parent'] );
			}

			$result = wp_insert_term(
				$section['titolo'],
				Sections::TAXONOMY,
				array(
					'slug'   => $key,
					'parent' => $parent_id,
				)
			);

			if ( is_wp_error( $result ) ) {
				$report['errors'][] = $key . ': ' . $result->get_error_message();
				continue;
			}

			update_term_meta( (int) $result['term_id'], Sections::TERM_KEY, $key );
			$report['created'][] = $key;
		}

		return $report;
	}
}
