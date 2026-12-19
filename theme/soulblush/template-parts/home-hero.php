<?php
/**
 * Home hero: immersive product scene (cut-outs + layered floating botanicals + strip selector).
 * Expects $args['slides'].
 */
$slides = isset( $args['slides'] ) ? $args['slides'] : array();
?>
<section class="sb-scene" data-scene aria-roledescription="carousel" aria-label="Featured products">
	<h1 class="sb-vh">Soul Blush — natural skin, hair, lip and body care</h1>
	<div class="sb-scene__bg" aria-hidden="true">
		<span class="sb-scene__tint" data-tint-a></span>
		<span class="sb-scene__tint sb-scene__tint--b" data-tint-b></span>
		<span class="sb-scene__glow"></span>
		<span class="sb-grain"></span>
	</div>
	<div class="sb-layer sb-layer--back" data-layer="back" aria-hidden="true"></div>
	<div class="sb-scene__words" aria-hidden="true">
		<?php foreach ( $slides as $i => $s ) : ?><span class="sb-scene__word<?php echo 0 === $i ? ' is-active' : ''; ?>" data-word><?php echo esc_html( $s['word'] ); ?></span><?php endforeach; ?>
	</div>
	<div class="sb-layer sb-layer--mid" data-layer="mid" aria-hidden="true"></div>

	<div class="sb-scene__top">
		<?php foreach ( $slides as $i => $s ) : ?>
		<div class="sb-scene__title<?php echo 0 === $i ? ' is-active' : ''; ?>" data-title>
			<span class="k"><?php echo esc_html( $s['kicker'] ); ?></span>
			<h2><?php echo esc_html( $s['name'] ); ?></h2>
			<span class="s"><?php echo esc_html( $s['sub'] ); ?></span>
		</div>
		<?php endforeach; ?>
	</div>

	<div class="sb-scene__stage" data-stage>
		<?php foreach ( $slides as $i => $s ) : ?>
		<figure class="sb-hslide<?php echo 0 === $i ? ' is-active' : ''; ?>" data-slide data-tint="<?php echo esc_attr( $s['tint'] ); ?>" data-items="<?php echo esc_attr( $s['items'] ); ?>">
			<div class="sb-hslide__tilt" data-tilt-el>
				<span class="sb-hslide__halo"></span>
				<img class="sb-hslide__img" src="<?php echo esc_url( sb_asset( 'img/cut/' . $s['art'] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $s['name'] ); ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : ''; ?>>
			</div>
			<span class="sb-hslide__shadow"></span>
		</figure>
		<?php endforeach; ?>
		<button class="sb-scene__arrow sb-scene__arrow--l" type="button" data-prev aria-label="Previous product"><?php sb_icon( 'arrow-l' ); ?></button>
		<button class="sb-scene__arrow sb-scene__arrow--r" type="button" data-next aria-label="Next product"><?php sb_icon( 'arrow' ); ?></button>
	</div>

	<div class="sb-layer sb-layer--front" data-layer="front" aria-hidden="true"></div>

	<div class="sb-scene__cta">
		<?php foreach ( $slides as $i => $s ) : ?>
		<a class="btn btn--primary magnetic sb-scene__btn<?php echo 0 === $i ? ' is-active' : ''; ?>" data-cta href="<?php echo esc_url( $s['url'] ); ?>"><span>Shop <?php echo esc_html( $s['name'] ); ?><?php echo $s['price'] ? ' · ' . esc_html( sb_money( $s['price'] ) ) : ''; ?></span><?php sb_icon( 'arrow' ); ?></a>
		<?php endforeach; ?>
		<a class="sb-scene__all" href="<?php echo esc_url( sb_shop_url() ); ?>">or browse the whole collection</a>
	</div>

	<div class="sb-strip" role="tablist" aria-label="Choose product">
		<?php foreach ( $slides as $i => $s ) : ?>
		<button class="sb-strip__item<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" role="tab" data-strip aria-label="<?php echo esc_attr( $s['name'] ); ?>" style="--c:<?php echo esc_attr( $s['tint'] ); ?>">
			<img src="<?php echo esc_url( sb_asset( 'img/cut/' . $s['art'] . '.webp' ) ); ?>" alt="" loading="lazy">
			<small><?php echo esc_html( $s['short'] ); ?></small>
		</button>
		<?php endforeach; ?>
	</div>
</section>
