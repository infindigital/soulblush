<?php
/**
 * Home hero: scroll-driven colour story. Real product photography on a colour that matches each product.
 * Expects $args['slides'].
 */
$slides = isset( $args['slides'] ) ? $args['slides'] : array();
if ( ! $slides ) { return; }
?>
<section class="sb-hero2" data-hero2 data-bgs="<?php echo esc_attr( implode( ',', wp_list_pluck( $slides, 'bg' ) ) ); ?>" style="--bg:<?php echo esc_attr( $slides[0]['bg'] ); ?>">
	<div class="sb-hero2__pin" data-pin>
		<div class="container sb-hero2__inner">
			<div class="sb-hero2__copy">
				<p class="eyebrow" data-in><span class="dot"></span>Natural skincare · Mangaluru</p>
				<h1 class="sb-hero2__title" data-in>Get your <em>natural skin</em> in a natural way.</h1>
				<p class="lead sb-hero2__lead" data-in>Skin, hair, lip and body care made with eco-certified organic ingredients — glycerites, herbs and essential oils.</p>
				<div class="sb-hero2__cta" data-in>
					<a class="btn btn--primary magnetic" href="<?php echo esc_url( sb_shop_url() ); ?>"><span>Shop the collection</span><?php sb_icon( 'arrow' ); ?></a>
					<a class="btn btn--ghost magnetic" href="#bestsellers"><span>Best sellers</span></a>
				</div>
				<ol class="sb-hero2__index" data-in>
					<?php foreach ( $slides as $i => $s ) : ?>
					<li><button type="button" data-idx="<?php echo (int) $i; ?>"<?php echo 0 === $i ? ' class="is-active"' : ''; ?>><em><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></em><b><?php echo esc_html( $s['short'] ); ?></b><i></i></button></li>
					<?php endforeach; ?>
				</ol>
			</div>
			<div class="sb-hero2__cards" data-cards>
				<?php foreach ( $slides as $i => $s ) : ?>
				<figure class="sb-h2card" data-card>
					<img src="<?php echo esc_url( $s['img'] ); ?>" alt="<?php echo esc_attr( $s['name'] ); ?>" <?php echo $i < 2 ? 'fetchpriority="high"' : 'loading="lazy"'; ?> draggable="false">
					<figcaption class="sb-h2card__tag">
						<span class="k"><?php echo esc_html( $s['kicker'] ); ?></span>
						<b><?php echo esc_html( $s['short'] ); ?></b>
						<span class="row"><span class="pr"><?php echo $s['price'] ? esc_html( sb_money( $s['price'] ) ) : ''; ?></span><a href="<?php echo esc_url( $s['url'] ); ?>" class="go" aria-label="View <?php echo esc_attr( $s['name'] ); ?>"><?php sb_icon( 'arrow' ); ?></a></span>
					</figcaption>
				</figure>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="sb-hero2__foot"><span class="sb-hero2__scroll">Scroll</span><span class="sb-hero2__bar"><i data-bar></i></span><span class="sb-hero2__count"><b data-cur>01</b> / <?php echo esc_html( sprintf( '%02d', count( $slides ) ) ); ?></span></div>
	</div>
</section>
