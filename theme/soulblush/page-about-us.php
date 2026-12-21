<?php
/**
 * About Us page (used automatically for the page with the slug "about-us").
 */
defined( 'ABSPATH' ) || exit;
get_header();

$pillars = array(
	array( 'Cruelty free', 'Our products are 100% pure and focus on organic, cruelty-free formulas, which tend to be healthier and are completely chemical free.', '<path d="M12 21s-7-4.4-9.3-9A5.3 5.3 0 0 1 12 6.2 5.3 5.3 0 0 1 21.3 12C19 16.6 12 21 12 21Z"/>' ),
	array( 'Hand made', 'We are the manufacturer of our own products. We believe in the power of doing things by hand.', '<path d="M7 11V6.5a1.5 1.5 0 0 1 3 0V11m0-1V4.5a1.5 1.5 0 0 1 3 0V10m0-.5V5.5a1.5 1.5 0 0 1 3 0V12m0-3.5a1.5 1.5 0 0 1 3 0V15c0 3.3-2.7 6-6 6h-1.5C8 21 6 19.5 4.9 17.4L3 13.8a1.5 1.5 0 0 1 2.4-1.7L7 14"/>' ),
	array( 'No sulphates · Paraben free', 'All our soaps and cleansers are completely free from sulphates.', '<path d="M12 3c3 3.5 5.5 6.4 5.5 10a5.5 5.5 0 0 1-11 0C6.5 9.4 9 6.5 12 3Z"/><path d="m9.5 13.5 1.8 1.8 3.4-3.6"/>' ),
	array( 'Free from synthetic fragrance oils', 'The aroma you get from our products comes from plant oils and essential oils.', '<path d="M5 19c0-8 5-13 14-14 0 9-5 14-13 14"/><path d="M5 19c2-4 5-7 9-9"/>' ),
);
?>

<!-- ===================== HERO ===================== -->
<section class="sb-page-hero sb-ab-hero">
	<div class="container">
		<p class="eyebrow"><span class="dot"></span>About us</p>
		<h1 class="sb-page-hero__title" data-split>Welcome to <em>Soul Blush</em></h1>
		<p class="sb-ab-hero__lead" data-reveal>A radiant journey through the heart of Mangalore, Karnataka, India. We invite you to embark on a voyage of self-care and natural beauty, inspired by the rich traditions and bountiful resources of this coastal paradise.</p>
	</div>
	<?php if ( function_exists( 'sb_leaves' ) ) { sb_leaves( 6 ); } ?>
</section>

<!-- ===================== STORY ===================== -->
<section class="sb-ab-story">
	<div class="container sb-ab-story__grid">
		<div class="sb-ab-story__media" data-reveal>
			<?php
			$collage = array( 'natural-sunscreen-with-spf-50-60gm', 'colrem-blush-liquid-lipstick', 'soulblush-pearl-milk-of-roses-moisturizer-60gm', 'soulblush-goatmilk-cleansing-milk' );
			foreach ( $collage as $slug ) :
				$cp = function_exists( 'sb_product_by_slug' ) ? sb_product_by_slug( $slug ) : null;
				if ( ! $cp ) { continue; }
			?>
			<a class="sb-ab-tile" href="<?php echo esc_url( $cp['url'] ); ?>">
				<img src="<?php echo esc_url( $cp['img_large'] ); ?>" alt="<?php echo esc_attr( sb_title( $cp['name'] ) ); ?>" loading="lazy">
				<span><?php echo esc_html( sb_title( $cp['name'] ) ); ?></span>
			</a>
			<?php endforeach; ?>
			<div class="sb-ab-story__badge"><img src="<?php echo esc_url( sb_asset( 'img/logo-badge.png' ) ); ?>" alt="" width="64" height="64"><span>Made by hand<br>in Mangaluru</span></div>
		</div>
		<div class="sb-ab-story__copy" data-reveal>
			<p class="eyebrow"><span class="dot"></span>Our story</p>
			<h2 class="sb-h2">Get your natural skin in a <em>natural way</em></h2>
			<p class="sb-ab-story__big">Soul Blush is thoughtful self-care with carefully curated formulas that enhance natural beauty. Committed to safe, cruelty-free and ethically sourced. Every product is handmade using certified natural ingredients.</p>
			<p>We are committed to only selling exceptional all-natural products and the best organic products that we feel comfortable using on ourselves, our friends and our families.</p>
			<div class="sb-ab-story__btns">
				<a class="btn" href="<?php echo esc_url( function_exists( 'sb_shop_url' ) ? sb_shop_url() : home_url( '/shop/' ) ); ?>"><span>Shop the collection</span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
			</div>
		</div>
	</div>
</section>

<!-- ===================== PROMISES ===================== -->
<section class="sb-ab-promise">
	<div class="container">
		<header class="sb-head sb-head--center">
			<p class="eyebrow eyebrow--center"><span class="dot"></span>What we stand for</p>
			<h2 class="sb-h2" data-split>Four promises in <em>every jar</em></h2>
		</header>
		<ol class="sb-ab-promise__grid">
			<?php foreach ( $pillars as $i => $pl ) : ?>
			<li class="sb-ab-card" data-reveal>
				<span class="sb-ab-card__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
				<svg class="sb-ab-card__ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $pl[2]; // phpcs:ignore ?></svg>
				<h3><?php echo esc_html( $pl[0] ); ?></h3>
				<p><?php echo esc_html( $pl[1] ); ?></p>
			</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>

<!-- ===================== CLOSING ===================== -->
<section class="sb-ab-close">
	<div class="container" data-reveal>
		<img src="<?php echo esc_url( sb_asset( 'img/logo-badge.png' ) ); ?>" alt="" width="84" height="84">
		<blockquote>Only exceptional, all-natural products — the kind we are happy to use on ourselves, our friends and our families.</blockquote>
		<a class="btn" href="<?php echo esc_url( function_exists( 'sb_shop_url' ) ? sb_shop_url() : home_url( '/shop/' ) ); ?>"><span>Start your ritual</span><svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg></a>
	</div>
</section>

<?php get_footer();
