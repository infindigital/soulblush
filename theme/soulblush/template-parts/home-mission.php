<?php
/** Home section 2: best sellers, Glow-Theory style. $args['best'] = normalized products. */
defined( 'ABSPATH' ) || exit;
$best = isset( $args['best'] ) ? array_slice( $args['best'], 0, 5 ) : array();
if ( ! $best ) { return; }
?>
<section class="sb-mis" id="mission">
	<div class="container">
		<div class="sb-mis__top">
			<h2 class="sb-mis__label" data-mis>Best sellers</h2>
			<div class="sb-mis__copy" data-mis>
				<p>Effective, gentle skincare rooted in nature &mdash; the Soul Blush favourites our community comes back to, every day.</p>
				<a class="sb-mis__btn" href="<?php echo esc_url( sb_shop_url() ); ?>">View all <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
			</div>
		</div>
		<div class="sb-mis__cards">
			<?php foreach ( $best as $p ) : ?>
			<article class="sb-mis__card" data-mis>
				<a class="sb-mis__ct" href="<?php echo esc_url( $p['url'] ); ?>"><span><?php echo esc_html( sb_title( $p['name'] ) ); ?></span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
				<a class="sb-mis__img" href="<?php echo esc_url( $p['url'] ); ?>" tabindex="-1"><img src="<?php echo esc_url( $p['img_large'] ); ?>" alt="<?php echo esc_attr( sb_title( $p['name'] ) ); ?>" loading="lazy"></a>
				<p class="sb-mis__pr"><?php echo wp_kses_post( $p['price_html'] ); ?></p>
				<div class="sb-mis__add"><?php echo $p['add_html']; // phpcs:ignore ?></div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
