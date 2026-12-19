<?php
/** Home: eco-certified organic ingredients, photographic stage with floating callouts. */
defined( 'ABSPATH' ) || exit;
$panel = array(
	array( 'glycerin', 'Glycerites', 'Deep hydration' ),
	array( 'herbs', 'Herbs', 'Calm radiance' ),
	array( 'oils', 'Essential oils', 'Ritual of care' ),
);
/* label, x%, y%, sparkle? */
$pills = array(
	array( 'Deep hydration', 40, 17, 0 ),
	array( 'Brightens dullness', 14, 34, 1 ),
	array( 'Calms & soothes', 73, 40, 0 ),
	array( 'Restores the skin barrier', 62, 56, 1 ),
	array( 'Smooths & softens', 20, 72, 0 ),
	array( '100% eco-certified', 56, 84, 0 ),
);
?>
<section class="sb-ing2" id="ingredients" data-ing2>
	<div class="sb-ing2__head">
		<h2>Crafted with <em>eco-certified</em> organic ingredients</h2>
	</div>
	<div class="sb-ing2__stage">
		<div class="sb-ing2__media" data-ing2-media>
			<div class="sb-ing2__zoom" data-ing2-img>
				<img class="sb-ing2__img" src="<?php echo esc_url( sb_asset( 'img/ing/scene.webp' ) ); ?>" srcset="<?php echo esc_url( sb_asset( 'img/ing/scene-sm.webp' ) ); ?> 1000w, <?php echo esc_url( sb_asset( 'img/ing/scene.webp' ) ); ?> 2000w" sizes="100vw" alt="Soul Blush serum surrounded by avocado, cucumber, lemon, mint and aloe" loading="lazy">
				<span class="sb-ing2__drop" aria-hidden="true"></span>
				<img class="sb-ing2__badge" src="<?php echo esc_url( sb_asset( 'img/logo-badge.png' ) ); ?>" alt="" aria-hidden="true">
			</div>
			<span class="sb-ing2__shine" aria-hidden="true"></span>
		</div>

		<div class="sb-ing2__pills">
			<?php foreach ( $pills as $p ) : ?>
			<span class="sb-ing2__pill" data-ing2-pill style="--x:<?php echo (int) $p[1]; ?>%;--y:<?php echo (int) $p[2]; ?>%"><?php if ( $p[3] ) : ?><svg class="ico"><use href="#i-sparkle"/></svg><?php endif; ?><?php echo esc_html( $p[0] ); ?></span>
			<?php endforeach; ?>
		</div>

		<ul class="sb-ing2__panel" data-ing2-panel>
			<?php foreach ( $panel as $it ) : ?>
			<li><img src="<?php echo esc_url( sb_asset( 'img/ing/' . $it[0] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $it[1] ); ?>" loading="lazy"><span><b><?php echo esc_html( $it[1] ); ?></b><?php echo esc_html( $it[2] ); ?></span></li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
