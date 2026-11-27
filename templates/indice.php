<?php
/**
 * Pagina indice di "Bandi di gara e contratti": card per gruppo e archivio.
 *
 * Variabili: $intro, $nota, $groups, $archivio.
 *
 * @package Amministrazione_Trasparente
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="at-indice">
	<?php if ( $intro ) : ?>
		<p class="at-lead"><?php echo esc_html( $intro ); ?></p>
	<?php endif; ?>
	<?php if ( $nota ) : ?>
		<div class="at-nota"><p><?php echo esc_html( $nota ); ?></p></div>
	<?php endif; ?>

	<?php foreach ( $groups as $at_g ) : ?>
		<section class="at-indice__gruppo">
			<p class="at-indice__titolo" role="heading" aria-level="2"><?php echo esc_html( $at_g['title'] ); ?></p>
			<?php if ( $at_g['sub'] ) : ?>
				<p class="at-indice__sotto"><?php echo esc_html( $at_g['sub'] ); ?></p>
			<?php endif; ?>
			<div class="at-cards">
				<?php foreach ( $at_g['cards'] as $at_c ) : ?>
					<div class="at-card<?php echo $at_c['links'] ? ' at-card--fase' : ''; ?>">
						<?php if ( $at_c['links'] ) : ?>
							<h3 class="at-card__titolo"><?php echo esc_html( $at_c['title'] ); ?></h3>
							<ul class="at-card__links">
								<?php foreach ( $at_c['links'] as $at_l ) : ?>
									<li><?php echo $at_l[1] ? '<a href="' . esc_url( $at_l[1] ) . '">' . esc_html( $at_l[0] ) . '</a>' : '<span>' . esc_html( $at_l[0] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
								<?php endforeach; ?>
							</ul>
						<?php elseif ( $at_c['url'] ) : ?>
							<h3 class="at-card__titolo"><a href="<?php echo esc_url( $at_c['url'] ); ?>"><?php echo esc_html( $at_c['title'] ); ?></a></h3>
							<?php if ( $at_c['rif'] ) : ?>
								<p class="at-card__rif"><?php echo esc_html( $at_c['rif'] ); ?></p>
							<?php endif; ?>
						<?php else : ?>
							<h3 class="at-card__titolo"><?php echo esc_html( $at_c['title'] ); ?></h3>
							<?php if ( $at_c['rif'] ) : ?>
								<p class="at-card__rif"><?php echo esc_html( $at_c['rif'] ); ?></p>
							<?php endif; ?>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endforeach; ?>

	<?php if ( $archivio ) : ?>
		<section class="at-indice__gruppo">
			<p class="at-indice__titolo" role="heading" aria-level="2"><?php esc_html_e( 'Archivio', 'amministrazione-trasparente' ); ?></p>
			<div class="at-cards at-cards--archivio">
				<?php foreach ( $archivio as $at_a ) : ?>
					<div class="at-card at-card--archivio">
						<h3 class="at-card__titolo"><a href="<?php echo esc_url( $at_a['url'] ); ?>"><?php echo esc_html( $at_a['title'] ); ?></a></h3>
						<p class="at-card__rif"><?php echo esc_html( $at_a['desc'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
</div>
