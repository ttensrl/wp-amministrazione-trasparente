<?php
/**
 * Pagina di sezione: breadcrumb, menu laterale, intestazione, nota, elenco.
 *
 * Variabili: $breadcrumbs, $sidebar, $eyebrow, $title, $meta, $lead, $nota, $content, $elenco, $children, $back.
 *
 * @package Amministrazione_Trasparente
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="at-pagina">
	<?php if ( $breadcrumbs ) : ?>
	<nav class="at-breadcrumb" aria-label="<?php esc_attr_e( 'Briciole di pane', 'amministrazione-trasparente' ); ?>">
		<ol>
			<?php foreach ( $breadcrumbs as $at_b ) : ?>
				<li><?php echo $at_b[1] ? '<a href="' . esc_url( $at_b[1] ) . '">' . esc_html( $at_b[0] ) . '</a>' : '<span aria-current="page">' . esc_html( $at_b[0] ) . '</span>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
			<?php endforeach; ?>
		</ol>
	</nav>
	<?php endif; ?>

	<div class="at-pagina__corpo<?php echo $sidebar ? ' has-sidebar' : ''; ?>">
		<?php if ( $sidebar ) : ?>
			<aside class="at-pagina__lato"><?php echo $sidebar; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></aside>
		<?php endif; ?>

		<main class="at-pagina__principale" id="at-principale">
			<?php if ( $back ) : ?>
				<a class="at-indietro" href="<?php echo esc_url( $back[1] ); ?>">‹ <?php echo esc_html( $back[0] ); ?></a>
			<?php endif; ?>
			<?php if ( $eyebrow ) : ?>
				<p class="at-pagina__eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $title ) : ?>
				<h1 class="at-pagina__titolo"><?php echo esc_html( $title ); ?></h1>
			<?php endif; ?>

			<?php if ( $meta ) : ?>
				<dl class="at-meta">
					<?php foreach ( $meta as $at_l => $at_v ) : ?>
						<div class="at-meta__voce"><dt><?php echo esc_html( $at_l ); ?></dt><dd><?php echo esc_html( $at_v ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>

			<?php if ( $lead ) : ?>
				<p class="at-lead"><?php echo esc_html( $lead ); ?></p>
			<?php endif; ?>

			<?php if ( $nota ) : ?>
				<div class="at-nota"><p><?php echo esc_html( $nota ); ?></p></div>
			<?php endif; ?>

			<?php if ( trim( wp_strip_all_tags( $content ) ) ) : ?>
				<div class="at-contenuto"><?php echo $content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>

			<?php if ( $children ) : ?>
				<ul class="at-figli">
					<?php foreach ( $children as $at_c ) : ?>
						<li class="at-figli__voce">
							<?php if ( $at_c['url'] ) : ?>
								<a href="<?php echo esc_url( $at_c['url'] ); ?>"><?php echo esc_html( $at_c['title'] ); ?></a>
							<?php else : ?>
								<span><?php echo esc_html( $at_c['title'] ); ?></span>
							<?php endif; ?>
							<?php if ( $at_c['rif'] ) : ?>
								<small><?php echo esc_html( $at_c['rif'] ); ?></small>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>

			<?php echo $elenco; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</main>
	</div>
</div>
