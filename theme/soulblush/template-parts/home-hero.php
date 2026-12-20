<?php
/** Home hero: full-bleed photographic serum scene with headline, floating callouts and the three key ingredients. */
defined( 'ABSPATH' ) || exit;
$panel = array(
	array( 'glycerin', 'Glycerites', 'Deep hydration' ),
	array( 'herbs', 'Herbs', 'Calm radiance' ),
	array( 'oils', 'Essential oils', 'Ritual of care' ),
);
/* label, x%, y% (of the photo), sparkle? */
$pills = array(
	array( 'Deep hydration', 60, 15, 0 ),
	array( 'Brightens dullness', 74, 22, 1 ),
	array( 'Calms & soothes', 76, 43, 0 ),
	array( 'Restores the skin barrier', 63, 60, 1 ),
	array( 'Smooths & softens', 80, 66, 0 ),
	array( '100% eco-certified', 84, 74, 0 ),
);
$lines = array( 'Crafted with', '<em>eco-certified</em>', 'organic ingredients' );
?>
<section class="sb-sh" id="top" data-sh>
	<div class="sb-sh__zoom" data-sh-zoom>
		<img class="sb-sh__img" data-sh-img src="<?php echo esc_url( sb_asset( 'img/ing/scene.webp' ) ); ?>" srcset="<?php echo esc_url( sb_asset( 'img/ing/scene-sm.webp' ) ); ?> 1000w, <?php echo esc_url( sb_asset( 'img/ing/scene.webp' ) ); ?> 2000w" sizes="100vw" alt="Soul Blush serum on a halved avocado, wrapped in cucumber, with lemon, mint and aloe vera" fetchpriority="high">
		<img class="sb-sh__badge" src="<?php echo esc_url( sb_asset( 'img/logo-badge.png' ) ); ?>" alt="" aria-hidden="true">
		<span class="sb-sh__drop" aria-hidden="true"></span>
		<?php foreach ( $pills as $p ) : ?>
		<span class="sb-sh__pill" data-sh-pill style="--x:<?php echo (int) $p[1]; ?>%;--y:<?php echo (int) $p[2]; ?>%"><?php if ( $p[3] ) : ?><svg class="ico"><use href="#i-sparkle"/></svg><?php endif; ?><?php echo esc_html( $p[0] ); ?></span>
		<?php endforeach; ?>
	</div>
	<span class="sb-sh__shine" aria-hidden="true"></span>

	<div class="sb-sh__copy">
		<p class="sb-sh__eyebrow" data-sh-fade><span class="dot"></span>Soul Blush &middot; Organic skincare</p>
		<h1 class="sb-sh__title" aria-label="Crafted with eco-certified organic ingredients">
			<?php foreach ( $lines as $l ) : ?><span class="sb-sh__ln" aria-hidden="true"><span data-sh-ln><?php echo $l; // phpcs:ignore -- static markup ?></span></span><?php endforeach; ?>
		</h1>
		<p class="sb-sh__sub" data-sh-fade>Get your natural skin in a natural way &mdash; small-batch skin, hair and lip care, made gently in Mangaluru.</p>
		<div class="sb-sh__btns" data-sh-fade>
			<a class="sb-sh__btn sb-sh__btn--solid" href="<?php echo esc_url( sb_shop_url() ); ?>">Shop now <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
			<a class="sb-sh__btn" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">Our story</a>
		</div>
	</div>

	<ul class="sb-sh__panel" data-sh-panel>
		<?php foreach ( $panel as $it ) : ?>
		<li><img src="<?php echo esc_url( sb_asset( 'img/ing/' . $it[0] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $it[1] ); ?>" loading="lazy"><span><b><?php echo esc_html( $it[1] ); ?></b><?php echo esc_html( $it[2] ); ?></span></li>
		<?php endforeach; ?>
	</ul>
</section>
