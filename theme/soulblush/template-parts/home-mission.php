<?php
/** Home section 2: mission statement + row of tall product cards. $args['cards'] = slides (name, short, url, img, bg). */
defined( 'ABSPATH' ) || exit;
$cards = isset( $args['cards'] ) ? array_slice( $args['cards'], 0, 5 ) : array();
?>
<section class="sb-mis" id="mission">
	<div class="container">
		<div class="sb-mis__top">
			<h2 class="sb-mis__label" data-mis>Our Mission</h2>
			<div class="sb-mis__copy" data-mis>
				<p>To make effective, gentle skincare accessible to everyone &mdash; rooted in nature, for healthy, confident skin, every day.</p>
				<a class="sb-mis__btn" href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">Our Story <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
			</div>
		</div>
		<div class="sb-mis__cards">
			<?php foreach ( $cards as $c ) : ?>
			<a class="sb-mis__card" href="<?php echo esc_url( $c['url'] ); ?>" data-mis>
				<span class="sb-mis__ct"><?php echo esc_html( $c['short'] ); ?><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></span>
				<span class="sb-mis__img" style="--bg:<?php echo esc_attr( $c['bg'] ); ?>"><img src="<?php echo esc_url( $c['img'] ); ?>" alt="<?php echo esc_attr( $c['name'] ); ?>" loading="lazy"></span>
			</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>
