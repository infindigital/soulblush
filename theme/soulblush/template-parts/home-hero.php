<?php
/** Home hero: full-width campaign banner slider. $args['slides'] */
$slides = isset( $args['slides'] ) ? $args['slides'] : array();
if ( ! $slides ) { return; }
?>
<section class="sb-banner" data-banner aria-roledescription="carousel" aria-label="Featured">
	<h1 class="sb-vh">Soul Blush — get your natural skin in a natural way</h1>
	<div class="sb-banner__stage">
		<?php foreach ( $slides as $i => $s ) : ?>
		<article class="sb-bslide<?php echo 0 === $i ? ' is-active' : ''; ?>" data-bslide style="--bg:<?php echo esc_attr( $s['bg'] ); ?>">
			<div class="sb-bslide__copy">
				<span class="k" data-b><?php echo esc_html( $s['kicker'] ); ?></span>
				<h2 data-b><?php echo wp_kses( $s['head'], array( 'em' => array(), 'br' => array() ) ); ?></h2>
				<p data-b><?php echo esc_html( $s['sub'] ); ?></p>
				<a class="btn btn--primary magnetic" data-b href="<?php echo esc_url( $s['url'] ); ?>"><span>Shop now</span><?php sb_icon( 'arrow' ); ?></a>
			</div>
			<div class="sb-bslide__media">
				<img src="<?php echo esc_url( $s['img'] ); ?>" alt="<?php echo esc_attr( $s['name'] ); ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : 'loading="lazy"'; ?> draggable="false">
				<a class="sb-bslide__tag" href="<?php echo esc_url( $s['url'] ); ?>"><span><b><?php echo esc_html( $s['short'] ); ?></b><?php echo $s['price'] ? '<i>' . esc_html( sb_money( $s['price'] ) ) . '</i>' : ''; ?></span><?php sb_icon( 'arrow' ); ?></a>
			</div>
		</article>
		<?php endforeach; ?>
		<button class="sb-banner__arrow sb-banner__arrow--l" type="button" data-prev aria-label="Previous"><?php sb_icon( 'arrow-l' ); ?></button>
		<button class="sb-banner__arrow sb-banner__arrow--r" type="button" data-next aria-label="Next"><?php sb_icon( 'arrow' ); ?></button>
	</div>
	<div class="sb-banner__bars" role="tablist">
		<?php foreach ( $slides as $i => $s ) : ?><button type="button" role="tab" data-bar aria-label="<?php echo esc_attr( $s['short'] ); ?>"><i></i></button><?php endforeach; ?>
	</div>
</section>
