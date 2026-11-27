<?php
/**
 * Indice della sezione "Amministrazione trasparente" o elenco delle sotto-sezioni di una pagina.
 *
 * Variabili: $intro, $cards (title, url, links[]), $vuota.
 *
 * @package Amministrazione_Trasparente
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="at-indice at-ts">
	<?php if ( $intro ) : ?>
		<p class="at-lead"><?php echo esc_html( $intro ); ?></p>
	<?php endif; ?>
	<?php if ( $vuota ) : ?>
		<div class="at-vuoto"><p><?php echo esc_html( $vuota ); ?></p></div>
	<?php endif; ?>
	<?php if ( $cards ) : ?>
		<div class="at-cards">
			<?php foreach ( $cards as $at_c ) : ?>
				<div class="at-card<?php echo $at_c['links'] ? ' at-card--fase' : ''; ?>">
					<h3 class="at-card__titolo">
						<?php echo $at_c['url'] ? '<a href="' . esc_url( $at_c['url'] ) . '">' . esc_html( $at_c['title'] ) . '</a>' : esc_html( $at_c['title'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</h3>
					<?php if ( $at_c['links'] ) : ?>
						<ul class="at-card__links">
							<?php foreach ( $at_c['links'] as $at_l ) : ?>
								<li><?php echo $at_l[1] ? '<a href="' . esc_url( $at_l[1] ) . '">' . esc_html( $at_l[0] ) . '</a>' : '<span>' . esc_html( $at_l[0] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</div>
