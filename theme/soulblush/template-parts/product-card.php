<?php
/**
 * Product card. Expects $args['p'] (see sb_normalize_product()).
 */
$p = isset( $args['p'] ) ? $args['p'] : null;
if ( ! $p ) { return; }
$title = sb_title( $p['name'] );
?>
<article class="sb-card" data-card>
	<a class="sb-card__media" href="<?php echo esc_url( $p['url'] ); ?>" aria-label="<?php echo esc_attr( $title ); ?>" data-cursor="View">
		<img class="sb-card__img" src="<?php echo esc_url( $p['img'] ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" decoding="async">
		<?php if ( ! empty( $p['img_hover'] ) ) : ?>
			<img class="sb-card__img sb-card__img--alt" src="<?php echo esc_url( $p['img_hover'] ); ?>" alt="" loading="lazy" decoding="async">
		<?php endif; ?>
		<?php if ( ! empty( $p['on_sale'] ) ) : ?><span class="sb-card__badge"><?php esc_html_e( 'Sale', 'soulblush' ); ?></span><?php endif; ?>
	</a>
	<div class="sb-card__body">
		<?php if ( ! empty( $p['cat'] ) ) : ?><span class="sb-card__cat"><?php echo esc_html( $p['cat'] ); ?></span><?php endif; ?>
		<h3 class="sb-card__title"><a href="<?php echo esc_url( $p['url'] ); ?>" title="<?php echo esc_attr( $p['name'] ); ?>"><?php echo esc_html( $title ); ?></a></h3>
		<div class="sb-card__foot">
			<span class="sb-card__price"><?php echo wp_kses_post( $p['price_html'] ); ?></span>
			<div class="sb-card__add"><?php echo $p['add_html']; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
		</div>
	</div>
</article>
