<?php
/** Home hero: giant wordmark card with a photographic botanical cut-out breaking out of it. */
defined( 'ABSPATH' ) || exit;
$word = array( 'Soul', 'Blush' );
$img  = sb_asset( 'img/cut/botanical.webp' );
?>
<section class="sb-bh" data-bh>
	<div class="sb-bh__bgleaf sb-bh__bgleaf--l" aria-hidden="true" data-bh-bg style="background-image:url('<?php echo esc_url( $img ); ?>')"></div>
	<div class="sb-bh__bgleaf sb-bh__bgleaf--r" aria-hidden="true" data-bh-bg style="background-image:url('<?php echo esc_url( $img ); ?>')"></div>
	<div class="sb-bh__card">
		<h1 class="sb-bh__word" aria-label="Soul Blush — get your natural skin in a natural way">
			<?php foreach ( $word as $w ) : ?>
			<span class="sb-bh__w" aria-hidden="true"><?php foreach ( preg_split( '//u', $w, -1, PREG_SPLIT_NO_EMPTY ) as $ch ) : ?><span class="sb-bh__ch"><i data-bh-ch><?php echo esc_html( $ch ); ?></i></span><?php endforeach; ?></span>
			<?php endforeach; ?>
		</h1>
		<p class="sb-bh__tag" data-bh-fade>Mangaluru &middot; Organic skincare</p>
		<img class="sb-bh__plant" data-bh-plant src="<?php echo esc_url( $img ); ?>" alt="Fresh lily, jasmine, aloe vera, mint, lemon and cucumber" fetchpriority="high">
		<p class="sb-bh__copy" data-bh-fade>Get your natural skin in a natural way. Small-batch skincare, hair and lip care crafted with eco-certified organic ingredients &mdash; gentle, effective and rooted in nature.</p>
		<a class="sb-bh__cta" data-bh-fade href="<?php echo esc_url( sb_shop_url() ); ?>">Shop now <svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
		<div class="sb-bh__soc" data-bh-fade>
			<a href="https://www.instagram.com/soulblush_/" target="_blank" rel="noopener" aria-label="Instagram"><svg class="ico"><use href="#i-insta"/></svg></a>
			<a href="https://wa.me/" target="_blank" rel="noopener" aria-label="WhatsApp"><svg class="ico"><use href="#i-whatsapp"/></svg></a>
			<a href="<?php echo esc_url( sb_shop_url() ); ?>" aria-label="Shop"><svg class="ico"><use href="#i-bag"/></svg></a>
		</div>
	</div>
</section>
