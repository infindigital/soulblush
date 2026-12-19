<?php
/** Best sellers: simple snap carousel. $args['best'] */
$best = isset( $args['best'] ) ? $args['best'] : array();
if ( ! $best ) { return; }
?>
<section class="sb-section sb-pk2" id="bestsellers" data-pk2>
	<div class="container">
		<header class="sb-pk2__head">
			<h2 class="sb-h2" data-split>Best <em>sellers</em></h2>
			<div class="sb-pk2__ctrl"><button class="sb-round" type="button" data-pk-prev aria-label="Previous"><?php sb_icon( 'arrow-l' ); ?></button><button class="sb-round" type="button" data-pk-next aria-label="Next"><?php sb_icon( 'arrow' ); ?></button></div>
		</header>
	</div>
	<div class="sb-pk2__track" data-pk-track tabindex="0">
		<?php foreach ( $best as $p ) : $title = sb_title( $p['name'] ); ?>
		<article class="sb-pk2__item">
			<a class="sb-pk2__media" href="<?php echo esc_url( $p['url'] ); ?>" aria-label="<?php echo esc_attr( $title ); ?>" draggable="false">
				<img src="<?php echo esc_url( $p['img_large'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" draggable="false">
				<?php if ( ! empty( $p['on_sale'] ) ) : ?><span class="sb-card__badge">Sale</span><?php endif; ?>
			</a>
			<h3><a href="<?php echo esc_url( $p['url'] ); ?>"><?php echo esc_html( $title ); ?></a></h3>
			<p class="pr"><?php echo wp_kses_post( $p['price_html'] ); ?></p>
			<div class="sb-card__add"><?php echo $p['add_html']; // phpcs:ignore ?></div>
		</article>
		<?php endforeach; ?>
	</div>
	<div class="container">
		<div class="sb-pk2__bar" aria-hidden="true"><i data-pk-bar></i></div>
		<p class="sb-pk2__all"><a class="btn btn--primary magnetic" href="<?php echo esc_url( sb_shop_url() ); ?>"><span>View all</span><?php sb_icon( 'arrow' ); ?></a></p>
	</div>
</section>
