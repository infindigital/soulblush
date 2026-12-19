<?php
/** Best sellers: 3D coverflow. $args['best'] */
$best = isset( $args['best'] ) ? $args['best'] : array();
if ( ! $best ) { return; }
?>
<section class="sb-section sb-picks" id="bestsellers" data-picks>
	<div class="sb-picks__bg" aria-hidden="true">
		<span class="sb-picks__spot"></span>
		<svg class="pk-f pk-f--1" data-parallax="-60"><use href="#b-mint"/></svg>
		<svg class="pk-f pk-f--2" data-parallax="50"><use href="#b-mint2"/></svg>
		<svg class="pk-f pk-f--3" data-parallax="-30"><use href="#b-rose"/></svg>
		<svg class="pk-f pk-f--4" data-parallax="70"><use href="#b-rose"/></svg>
		<svg class="pk-f pk-f--5" data-parallax="-45"><use href="#b-spark"/></svg>
		<svg class="pk-f pk-f--6" data-parallax="40"><use href="#b-spark"/></svg>
	</div>
	<div class="container">
		<header class="sb-head sb-head--center">
			<p class="eyebrow eyebrow--center" data-reveal><span class="dot"></span>Best sellers</p>
			<h2 class="sb-h2" data-split>Loved <em>by skin</em>, chosen by you</h2>
		</header>
	</div>
	<div class="sb-cf" data-cf>
		<button class="sb-scene__arrow sb-scene__arrow--l" type="button" data-cf-prev aria-label="Previous"><?php sb_icon( 'arrow-l' ); ?></button>
		<button class="sb-scene__arrow sb-scene__arrow--r" type="button" data-cf-next aria-label="Next"><?php sb_icon( 'arrow' ); ?></button>
		<ul class="sb-cf__track">
			<?php foreach ( $best as $p ) : $title = sb_title( $p['name'] ); ?>
			<li class="sb-cf__item" data-cf-item>
				<a class="sb-cf__media" href="<?php echo esc_url( $p['url'] ); ?>" aria-label="<?php echo esc_attr( $title ); ?>" draggable="false">
					<img src="<?php echo esc_url( $p['img_large'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" draggable="false">
					<?php if ( ! empty( $p['on_sale'] ) ) : ?><span class="sb-card__badge">Sale</span><?php endif; ?>
				</a>
				<div class="sb-cf__cap">
					<?php if ( ! empty( $p['cat'] ) ) : ?><span class="k"><?php echo esc_html( $p['cat'] ); ?></span><?php endif; ?>
					<h3><a href="<?php echo esc_url( $p['url'] ); ?>"><?php echo esc_html( $title ); ?></a></h3>
					<div class="row"><span class="pr"><?php echo wp_kses_post( $p['price_html'] ); ?></span><span class="sb-card__add"><?php echo $p['add_html']; // phpcs:ignore ?></span></div>
				</div>
			</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="sb-cf__dots" data-cf-dots aria-hidden="true"><?php foreach ( $best as $i => $p ) : ?><i></i><?php endforeach; ?></div>
</section>
