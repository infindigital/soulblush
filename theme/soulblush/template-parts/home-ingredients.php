<?php
/** Home: eco-certified organic ingredients, product stage with floating callouts. */
defined( 'ABSPATH' ) || exit;
$panel = array(
	array( 'glycerin', 'Glycerites', 'Deep hydration' ),
	array( 'herbs', 'Herbs', 'Calm radiance' ),
	array( 'oils', 'Essential oils', 'Ritual of care' ),
);
/* label, x%, y%, sparkle? */
$pills = array(
	array( 'Deep hydration', 57, 30, 0 ),
	array( 'Calms & soothes', 68, 42, 0 ),
	array( 'Brightens dullness', 26, 40, 1 ),
	array( 'Restores the skin barrier', 62, 56, 1 ),
	array( 'Smooths & softens', 27, 58, 0 ),
	array( '100% eco-certified', 58, 72, 0 ),
);
?>
<section class="sb-ing2" id="ingredients" data-ing2>
	<div class="sb-ing2__head">
		<h2>Crafted with <em>eco-certified</em> organic ingredients</h2>
	</div>
	<div class="sb-ing2__stage">
		<div class="sb-ing2__bg" aria-hidden="true">ORGANIC ESSENCE</div>

		<ul class="sb-ing2__panel" data-ing2-panel>
			<?php foreach ( $panel as $it ) : ?>
			<li><img src="<?php echo esc_url( sb_asset( 'img/ing/' . $it[0] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $it[1] ); ?>" loading="lazy"><span><b><?php echo esc_html( $it[1] ); ?></b><?php echo esc_html( $it[2] ); ?></span></li>
			<?php endforeach; ?>
		</ul>

		<div class="sb-ing2__art" aria-hidden="true">
			<svg class="ico a1"><use href="#b-citrus"/></svg>
			<svg class="ico a2"><use href="#b-citrus"/></svg>
			<svg class="ico a3"><use href="#b-leaf"/></svg>
			<svg class="ico a4"><use href="#b-leaf-d"/></svg>
			<svg class="ico a5"><use href="#b-mint"/></svg>
			<svg class="ico a6"><use href="#b-mint2"/></svg>
		</div>

		<div class="sb-ing2__bottle" data-ing2-bottle><img src="<?php echo esc_url( sb_asset( 'img/cut/glow.webp' ) ); ?>" alt="Soul Blush Glow serum" loading="lazy"></div>

		<?php foreach ( $pills as $p ) : ?>
		<span class="sb-ing2__pill" data-ing2-pill style="left:<?php echo (int) $p[1]; ?>%;top:<?php echo (int) $p[2]; ?>%"><?php if ( $p[3] ) : ?><svg class="ico"><use href="#i-sparkle"/></svg><?php endif; ?><?php echo esc_html( $p[0] ); ?></span>
		<?php endforeach; ?>

		<span class="sb-ing2__vol" data-ing2-pill>15 ml</span>
	</div>
</section>
