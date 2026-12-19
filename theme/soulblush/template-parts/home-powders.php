<?php
/** Powders & clays: strip selector + big stage. $args['powders'] */
$powders = isset( $args['powders'] ) ? $args['powders'] : array();
if ( ! $powders ) { return; }
$blurbs = array(
	'multani-mitti'                          => 'Fuller’s earth for oil control, a clearer-looking face and that classic fresh-washed glow.',
	'sidr-powder'                            => 'Traditional sidr leaf powder — cleansing, clarifying and wonderfully gentle.',
	'beetroot-powder'                        => 'A natural blush for lips and cheeks, rich in colour and good for a rosy mask.',
	'soulblush-bulgarian-rose-petals-powder' => 'Finely milled Bulgarian rose petals to soothe, tone and perfume your masks.',
	'soulblush-russian-blue-clay'            => 'A mineral-rich clay that draws out impurities and leaves skin feeling reset.',
	'soulblush-moroccan-nila-powder'         => 'Deep-blue botanical powder, used to even out tone and refresh dull skin.',
);
?>
<section class="sb-section sb-dark sb-pw" data-pw>
	<div class="sb-dark__leaves" aria-hidden="true"><svg><use href="#b-leaf"/></svg><svg><use href="#b-leaf"/></svg><svg><use href="#b-leaf"/></svg></div>
	<div class="sb-pw__fl" data-layer-static aria-hidden="true"></div>
	<div class="container">
		<header class="sb-head sb-head--center">
			<p class="eyebrow eyebrow--light eyebrow--center" data-reveal><span class="dot"></span>From the earth</p>
			<h2 class="sb-h2" data-split>Pure powders &amp; <em>clays</em></h2>
		</header>
		<div class="sb-pw__stage">
			<?php foreach ( $powders as $i => $p ) : $title = sb_title( $p['name'] ); ?>
			<article class="sb-pw__view<?php echo 0 === $i ? ' is-active' : ''; ?>" data-pw-view>
				<a class="sb-pw__orb" href="<?php echo esc_url( $p['url'] ); ?>" aria-label="<?php echo esc_attr( $title ); ?>"><img src="<?php echo esc_url( $p['img_large'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy"></a>
				<div class="sb-pw__info">
					<span class="k"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?> / <?php echo esc_html( sprintf( '%02d', count( $powders ) ) ); ?></span>
					<h3><?php echo esc_html( $title ); ?></h3>
					<p><?php echo esc_html( isset( $blurbs[ $p['slug'] ] ) ? $blurbs[ $p['slug'] ] : 'Pure, simple, beautiful — straight from the earth.' ); ?></p>
					<div class="row"><span class="pr"><?php echo wp_kses_post( $p['price_html'] ); ?></span><span class="sb-card__add"><?php echo $p['add_html']; // phpcs:ignore ?></span></div>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
		<div class="sb-pwstrip" role="tablist">
			<?php foreach ( $powders as $i => $p ) : ?>
			<button class="sb-pwstrip__item<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" role="tab" data-pw-tab aria-label="<?php echo esc_attr( sb_title( $p['name'] ) ); ?>">
				<img src="<?php echo esc_url( $p['img'] ); ?>" alt="" loading="lazy"><small><?php echo esc_html( preg_replace( '/^(soulblush|soul blush)\s*/i', '', sb_title( $p['name'] ) ) ); ?></small>
			</button>
			<?php endforeach; ?>
		</div>
		<p class="sb-pw__more"><a class="btn btn--cream magnetic" href="<?php echo esc_url( add_query_arg( 'product_cat', 'skincare', sb_shop_url() ) ); ?>"><span>See all skincare</span><?php sb_icon( 'arrow' ); ?></a></p>
	</div>
</section>
