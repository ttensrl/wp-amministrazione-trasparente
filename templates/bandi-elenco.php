<?php
/**
 * Elenco dei bandi: filtro per anno, tabella (card su mobile), paginazione.
 *
 * Variabili: $instance, $caption, $query (WP_Query|null), $cols, $show_filter, $years,
 * $anno, $p_anno, $p_pag, $paged, $base_url, $reset_url, $keep, $empty_text, $custom_empty,
 * $found, $updated, $show_updated, $pagination.
 *
 * @package Amministrazione_Trasparente
 */

use Amministrazione_Trasparente\Modules\Bandi\Fields;

defined( 'ABSPATH' ) || exit;

$at_id      = 'at-bandi-' . $instance;
$at_caption = '' !== $caption ? $caption : __( 'Procedure di affidamento', 'amministrazione-trasparente' );
$at_has     = $query && $query->have_posts();
$at_ext     = '<svg class="at-icona" aria-hidden="true" focusable="false" width="14" height="14" viewBox="0 0 16 16"><path fill="currentColor" d="M9 1h6v6h-1.5V3.6L7.8 9.3 6.7 8.2l5.7-5.7H9V1zM2 3h4v1.5H3.5v8h8V10H13v4H2V3z"/></svg>';
?>
<section class="at-bandi" id="<?php echo esc_attr( $at_id ); ?>" aria-label="<?php echo esc_attr( $at_caption ); ?>">

	<?php if ( $show_filter ) : ?>
		<form class="at-bandi__filtro" method="get" action="<?php echo esc_url( $base_url ); ?>#<?php echo esc_attr( $at_id ); ?>">
			<?php foreach ( $keep as $at_k => $at_v ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $at_k ); ?>" value="<?php echo esc_attr( $at_v ); ?>">
			<?php endforeach; ?>
			<div class="at-bandi__campo">
				<label for="<?php echo esc_attr( $at_id ); ?>-anno"><?php esc_html_e( 'Anno di pubblicazione', 'amministrazione-trasparente' ); ?></label>
				<select id="<?php echo esc_attr( $at_id ); ?>-anno" name="<?php echo esc_attr( $p_anno ); ?>">
					<option value=""><?php esc_html_e( 'Tutti gli anni', 'amministrazione-trasparente' ); ?></option>
					<?php foreach ( $years as $at_y ) : ?>
						<option value="<?php echo esc_attr( $at_y ); ?>" <?php selected( (int) $anno, (int) $at_y ); ?>><?php echo esc_html( $at_y ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<button type="submit" class="at-bandi__applica"><?php esc_html_e( 'Filtra', 'amministrazione-trasparente' ); ?></button>
			<?php if ( $anno ) : ?>
				<a class="at-bandi__reimposta" href="<?php echo esc_url( $reset_url ); ?>#<?php echo esc_attr( $at_id ); ?>"><?php esc_html_e( 'Reimposta', 'amministrazione-trasparente' ); ?></a>
			<?php endif; ?>
		</form>
	<?php endif; ?>

	<?php if ( $at_has ) : ?>
		<p class="at-bandi__conteggio" role="status">
			<?php
			if ( $anno ) {
				/* translators: 1: numero di procedure, 2: anno. */
				printf( esc_html( _n( '%1$d procedura · anno %2$d', '%1$d procedure · anno %2$d', (int) $found, 'amministrazione-trasparente' ) ), (int) $found, (int) $anno );
			} else {
				/* translators: %d: numero di procedure. */
				printf( esc_html( _n( '%d procedura', '%d procedure', (int) $found, 'amministrazione-trasparente' ) ), (int) $found );
			}
			?>
		</p>

		<div class="at-bandi__scheda">
			<p class="at-bandi__intestazione" role="heading" aria-level="2"><?php echo esc_html( $at_caption ); ?></p>
			<div class="at-bandi__scroll">
				<table class="at-bandi__tabella">
					<caption class="screen-reader-text"><?php echo esc_html( $at_caption ); ?></caption>
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Procedura', 'amministrazione-trasparente' ); ?></th>
							<?php if ( in_array( 'cig', $cols, true ) ) : ?>
								<th scope="col"><?php esc_html_e( 'CIG', 'amministrazione-trasparente' ); ?></th>
							<?php endif; ?>
							<?php if ( in_array( 'data', $cols, true ) ) : ?>
								<th scope="col"><?php esc_html_e( 'Pubblicata il', 'amministrazione-trasparente' ); ?></th>
							<?php endif; ?>
							<th scope="col"><?php esc_html_e( 'Collegamenti', 'amministrazione-trasparente' ); ?></th>
						</tr>
					</thead>
					<tbody>
						<?php
						while ( $query->have_posts() ) :
							$query->the_post();
							$at_post  = get_post();
							$at_cig   = Fields::cig( $at_post );
							$at_bdncp = in_array( 'bdncp', $cols, true ) ? Fields::link_bdncp( $at_post ) : '';
							?>
							<tr>
								<td class="at-bandi__oggetto"><a href="<?php the_permalink(); ?>"><?php echo esc_html( wp_strip_all_tags( get_the_title() ) ); ?></a></td>
								<?php if ( in_array( 'cig', $cols, true ) ) : ?>
									<td class="at-bandi__cig" data-etichetta="<?php esc_attr_e( 'CIG', 'amministrazione-trasparente' ); ?>"><?php echo $at_cig ? esc_html( $at_cig ) : '<span aria-hidden="true">—</span><span class="screen-reader-text">' . esc_html__( 'non indicato', 'amministrazione-trasparente' ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
								<?php endif; ?>
								<?php if ( in_array( 'data', $cols, true ) ) : ?>
									<td class="at-bandi__data" data-etichetta="<?php esc_attr_e( 'Pubblicata il', 'amministrazione-trasparente' ); ?>"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time></td>
								<?php endif; ?>
								<td class="at-bandi__link">
									<a class="at-bandi__bottone" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Scheda e documenti', 'amministrazione-trasparente' ); ?></a>
									<?php if ( $at_bdncp ) : ?>
										<a class="at-bandi__bottone at-bandi__bottone--esterno" href="<?php echo esc_url( $at_bdncp ); ?>" rel="noopener"><?php esc_html_e( 'Apri su BDNCP', 'amministrazione-trasparente' ); ?><?php echo $at_ext; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span class="screen-reader-text"> <?php esc_html_e( '(sito esterno)', 'amministrazione-trasparente' ); ?></span></a>
									<?php endif; ?>
								</td>
							</tr>
						<?php endwhile; ?>
					</tbody>
				</table>
			</div>
		</div>

		<?php if ( $pagination ) : ?>
			<nav class="at-bandi__paginazione" aria-label="<?php esc_attr_e( 'Paginazione', 'amministrazione-trasparente' ); ?>">
				<?php echo wp_kses_post( $pagination ); ?>
			</nav>
		<?php endif; ?>
	<?php else : ?>
		<div class="at-vuoto">
			<p class="at-vuoto__titolo" role="heading" aria-level="2"><?php echo $custom_empty ? esc_html__( 'Nessun atto da pubblicare', 'amministrazione-trasparente' ) : esc_html__( 'Nessun atto pubblicato', 'amministrazione-trasparente' ); ?></p>
			<p><?php echo esc_html( $empty_text ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( $show_updated && $updated ) : ?>
		<p class="at-bandi__aggiornamento">
		<?php
			/* translators: %s: data di ultimo aggiornamento. */
			printf( esc_html__( 'Ultimo aggiornamento della sezione: %s', 'amministrazione-trasparente' ), esc_html( get_date_from_gmt( $updated, 'd/m/Y' ) ) );
		?>
		</p>
	<?php endif; ?>
</section>
