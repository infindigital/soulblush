<?php
/**
 * Video reviews carousel. $args['reviews'] = array( array( 'product' => (normalized product), 'video' => 'optional mp4 url', 'poster' => 'optional image' ) )
 */
$reviews = isset( $args['reviews'] ) ? $args['reviews'] : array();
if ( ! $reviews ) { return; }
?>
<section class="sb-section sb-vr" data-vr>
	<div class="container">
		<header class="sb-head sb-head--center">
						<h2 class="sb-h2" data-split>Reviews from our <em>community</em></h2>
		</header>
	</div>
	<div class="sb-vr__wrap">
	<button class="sb-vr__arrow sb-vr__arrow--p" type="button" data-vr-prev aria-label="Previous"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m15 5-7 7 7 7"/></svg></button>
	<button class="sb-vr__arrow sb-vr__arrow--n" type="button" data-vr-next aria-label="Next"><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m9 5 7 7-7 7"/></svg></button>
	<div class="sb-vr__track" data-vr-track>
		<?php foreach ( $reviews as $r ) : $p = $r['product']; $title = sb_title( $p['name'] ); $poster = ! empty( $r['poster'] ) ? $r['poster'] : $p['img_large']; ?>
		<figure class="sb-vr__item" data-vr-item>
			<div class="sb-vr__frame">
				<?php if ( ! empty( $r['video'] ) ) : ?>
					<video src="<?php echo esc_url( $r['video'] ); ?>" poster="<?php echo esc_url( $poster ); ?>" muted loop playsinline preload="none" data-vr-video></video>
					<button class="sb-vr__mute" type="button" data-vr-mute aria-label="Toggle sound"><svg class="ico" viewBox="0 0 24 24"><path d="M4 9v6h4l5 4V5L8 9H4Z" fill="currentColor"/><path class="x" d="m17 9 5 6m0-6-5 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg></button>
				<?php elseif ( ! empty( $r['embed'] ) ) : ?>
					<img src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" draggable="false">
					<iframe class="sb-vr__embed" data-vr-embed="https://www.instagram.com/reel/<?php echo esc_attr( $r['embed'] ); ?>/embed/" title="<?php echo esc_attr( $title ); ?> review on Instagram" allowfullscreen allow="autoplay; encrypted-media; fullscreen" scrolling="no" frameborder="0"></iframe>
				<?php else : ?>
					<img src="<?php echo esc_url( $poster ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" draggable="false">
				<?php endif; ?>
			</div>
			<a class="sb-vr__prod" href="<?php echo esc_url( $p['url'] ); ?>">
				<img src="<?php echo esc_url( $p['img'] ); ?>" alt="" loading="lazy">
				<span><small><?php echo esc_html( $p['cat'] ); ?></small><b><?php echo esc_html( $title ); ?></b><i><?php echo wp_kses_post( $p['price_html'] ); ?></i></span>
			</a>
		</figure>
		<?php endforeach; ?>
	</div>
	</div>
	<div class="sb-vr__dots" data-vr-dots aria-hidden="true"><?php foreach ( $reviews as $r ) : ?><i></i><?php endforeach; ?></div>
</section>
