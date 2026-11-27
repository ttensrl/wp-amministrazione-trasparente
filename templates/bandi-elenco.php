<?php
/**
 * Elenco dei bandi.
 *
 * Variabili: $instance, $caption, $query (WP_Query|null), $cols, $show_filter, $years,
 * $anno, $p_anno, $p_pag, $paged, $base_url, $keep, $empty_text, $updated, $pagination.
 *
 * @package Amministrazione_Trasparente
 */

use Amministrazione_Trasparente\Modules\Bandi\Fields;

defined( 'ABSPATH' ) || exit;

$at_id      = 'at-bandi-' . $instance;
$at_caption = '' !== $caption ? $caption : __( 'Elenco dei bandi', 'amministrazione-trasparente' );
$at_has     = $query && $query->have_posts();
?>
<section class="at-bandi" id="<?php echo esc_attr( $at_id ); ?>" aria-labelledby="<?php echo esc_attr( $at_id ); ?>-titolo">
	<h2 class="at-bandi__titolo screen-reader-text" id="<?php echo esc_attr( $at_id ); ?>-titolo"><?php echo esc_html( $at_caption ); ?></h2>

	<?php if ( $show_filter ) : ?>
		<form class="at-bandi__filtro" method="get" action="<?php echo esc_url( $base_url ); ?>#<?php echo esc_attr( $at_id ); ?>">
			<?php foreach ( $keep as $at_k => $at_v ) : ?>
				<input type="hidden" name="<?php echo esc_attr( $at_k ); ?>" value="<?php echo esc_attr( $at_v ); ?>">
			<?php endforeach; ?>
			<label for="<?php echo esc_attr( $at_id ); ?>-anno"><?php esc_html_e( 'Anno di pubblicazione', 'amministrazione-trasparente' ); ?></label>
			<select id="<?php echo esc_attr( $at_id ); ?>-anno" name="<?php echo esc_attr( $p_anno ); ?>">
				<option value=""><?php esc_html_e( 'Tutti gli anni', 'amministrazione-trasparente' ); ?></option>
				<?php foreach ( $years as $at_y ) : ?>
					<option value="<?php echo esc_attr( $at_y ); ?>" <?php selected( (int) $anno, (int) $at_y ); ?>><?php echo esc_html( $at_y ); ?></option>
				<?php endforeach; ?>
			</select>
			<button type="submit" class="at-bandi__applica"><?php esc_html_e( 'Filtra', 'amministrazione-trasparente' ); ?></button>
		</form>
	<?php endif; ?>

	<?php if ( $at_has ) : ?>
		<div class="at-bandi__scroll">
			<table class="at-bandi__tabella">
				<caption class="screen-reader-text"><?php echo esc_html( $at_caption ); ?></caption>
				<thead>
					<tr>
						<th scope="col"><?php esc_html_e( 'Oggetto', 'amministrazione-trasparente' ); ?></th>
						<?php if ( in_array( 'cig', $cols, true ) ) : ?>
							<th scope="col"><?php esc_html_e( 'CIG', 'amministrazione-trasparente' ); ?></th>
						<?php endif; ?>
						<?php if ( in_array( 'data', $cols, true ) ) : ?>
							<th scope="col"><?php esc_html_e( 'Data di pubblicazione', 'amministrazione-trasparente' ); ?></th>
						<?php endif; ?>
						<?php if ( in_array( 'bdncp', $cols, true ) ) : ?>
							<th scope="col"><?php esc_html_e( 'BDNCP', 'amministrazione-trasparente' ); ?></th>
						<?php endif; ?>
					</tr>
				</thead>
				<tbody>
					<?php
					while ( $query->have_posts() ) :
						$query->the_post();
						$at_post = get_post();
						?>
						<tr>
							<td class="at-bandi__oggetto"><a href="<?php the_permalink(); ?>"><?php echo esc_html( wp_strip_all_tags( get_the_title() ) ); ?></a></td>
							<?php if ( in_array( 'cig', $cols, true ) ) : ?>
								<td class="at-bandi__cig"><?php echo esc_html( Fields::cig( $at_post ) ); ?></td>
							<?php endif; ?>
							<?php if ( in_array( 'data', $cols, true ) ) : ?>
								<td class="at-bandi__data"><time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'd/m/Y' ) ); ?></time></td>
							<?php endif; ?>
							<?php if ( in_array( 'bdncp', $cols, true ) ) : ?>
								<td class="at-bandi__bdncp">
									<?php $at_bdncp = Fields::link_bdncp( $at_post ); ?>
									<?php if ( $at_bdncp ) : ?>
										<a href="<?php echo esc_url( $at_bdncp ); ?>" rel="noopener"><?php esc_html_e( 'Apri in BDNCP', 'amministrazione-trasparente' ); ?></a>
									<?php endif; ?>
								</td>
							<?php endif; ?>
						</tr>
					<?php endwhile; ?>
				</tbody>
			</table>
		</div>
		<?php if ( $pagination ) : ?>
			<nav class="at-bandi__paginazione" aria-label="<?php esc_attr_e( 'Paginazione', 'amministrazione-trasparente' ); ?>">
				<?php echo wp_kses_post( $pagination ); ?>
			</nav>
		<?php endif; ?>
	<?php else : ?>
		<p class="at-bandi__vuoto"><?php echo esc_html( $empty_text ); ?></p>
	<?php endif; ?>

	<?php if ( $updated ) : ?>
		<p class="at-bandi__aggiornamento">
		<?php
			/* translators: %s: data di ultimo aggiornamento. */
			printf( esc_html__( 'Ultimo aggiornamento della sezione: %s', 'amministrazione-trasparente' ), esc_html( get_date_from_gmt( $updated, 'd/m/Y' ) ) );
		?>
		</p>
	<?php endif; ?>
</section>
