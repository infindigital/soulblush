<?php
/**
 * Template Name: About Us
 *
 * About Us page (used automatically for the page with the slug "about-us").
 * Editorial layout: giant wordmark over a photo, product photography in framed boxes, oversized background words.
 */
defined( 'ABSPATH' ) || exit;
get_header();

/* Product photography, pulled from the shop by slug (first gallery image). */
$sb_ab_img = function ( $slug ) {
	$p = function_exists( 'sb_product_by_slug' ) ? sb_product_by_slug( $slug ) : null;
	return $p ? array( 'src' => $p['img_large'], 'url' => $p['url'], 'alt' => sb_title( $p['name'] ) ) : array( 'src' => '', 'url' => '#', 'alt' => '' );
};
$im_hero   = $sb_ab_img( 'colrem-blush-liquid-lipstick' );
$im_serum  = $sb_ab_img( 'soulblush-skin-brightening-kumkumadi-facial-oil-15ml' );
$im_milk   = $sb_ab_img( 'soulblush-goatmilk-cleansing-milk' );
$im_baby   = $sb_ab_img( 'soulblush-juinor-care-saffy-and-soft-face-wash-120ml-2' );
$im_tint   = $sb_ab_img( 'soulblush-pure-glow-rice-skin-tint-bbcc-cream-35gm' );
$im_gel    = $sb_ab_img( 'soulblush-pure-organic-aloevera-gel-for-skin-and-hair' );
$im_cream  = $sb_ab_img( 'soulblush-pearl-milk-of-roses-moisturizer-60gm' );
$shop      = function_exists( 'sb_shop_url' ) ? sb_shop_url() : home_url( '/shop/' );

$arrow = '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>';

$promises = array(
	array( 'Cruelty free', 'Our products are 100% pure and focus on organic, cruelty-free formulas, which tend to be healthier and are completely chemical free.' ),
	array( 'Hand made', 'We are the manufacturer of our own products. We believe in the power of doing things by hand.' ),
	array( 'No sulphates · Paraben free', 'All our soaps and cleansers are completely free from sulphates.' ),
	array( 'No synthetic fragrance oils', 'The aroma you get from our products comes from plant oils and essential oils.' ),
);
?>

<!-- ===================== HERO: giant wordmark over photo ===================== -->
<section class="ab-hero">
	<?php if ( $im_hero['src'] ) : ?><img class="ab-hero__img" src="<?php echo esc_url( $im_hero['src'] ); ?>" alt="" fetchpriority="high"><?php endif; ?>
	<h1 class="ab-hero__word" aria-label="Soul Blush"><span data-ab-word>Soul Blush</span></h1>
</section>

<!-- ===================== INTRO ===================== -->
<section class="ab-intro">
	<div class="container ab-intro__grid">
		<div class="ab-intro__copy" data-reveal>
			<h2 class="ab-h">Get your natural skin in a <em>natural way</em></h2>
			<p class="ab-sm">Welcome to Soul Blush, a radiant journey through the heart of Mangalore, Karnataka, India. We invite you to embark on a voyage of self-care and natural beauty, inspired by the rich traditions and bountiful resources of this coastal paradise.</p>
			<p class="ab-sm">Soul Blush is thoughtful self-care with carefully curated formulas that enhance natural beauty. Committed to safe, cruelty-free and ethically sourced. Every product is handmade using certified natural ingredients.</p>
			<a class="ab-btn" href="<?php echo esc_url( $shop ); ?>"><span>Shop the collection</span><?php echo $arrow; // phpcs:ignore ?></a>
		</div>
		<a class="ab-frame ab-intro__img" href="<?php echo esc_url( $im_serum['url'] ); ?>" data-reveal><img src="<?php echo esc_url( $im_serum['src'] ); ?>" alt="<?php echo esc_attr( $im_serum['alt'] ); ?>" loading="lazy"></a>
	</div>
</section>

<!-- ===================== PURE CARE ===================== -->
<section class="ab-care">
	<div class="container ab-care__grid">
		<a class="ab-frame ab-care__a" href="<?php echo esc_url( $im_milk['url'] ); ?>" data-reveal><img src="<?php echo esc_url( $im_milk['src'] ); ?>" alt="<?php echo esc_attr( $im_milk['alt'] ); ?>" loading="lazy"></a>
		<a class="ab-frame ab-care__b" href="<?php echo esc_url( $im_baby['url'] ); ?>" data-reveal><img src="<?php echo esc_url( $im_baby['src'] ); ?>" alt="<?php echo esc_attr( $im_baby['alt'] ); ?>" loading="lazy"></a>
		<div class="ab-care__copy" data-reveal>
			<h2 class="ab-h">Pure care <em>by nature</em></h2>
			<p class="ab-sm">We are committed to only selling exceptional all-natural products and the best organic products that we feel comfortable using on ourselves, our friends and our families.</p>
			<p class="ab-sm">Handmade in small batches in Mangaluru, with plant oils and essential oils for every aroma.</p>
			<a class="ab-frame ab-care__c" href="<?php echo esc_url( $im_tint['url'] ); ?>"><img src="<?php echo esc_url( $im_tint['src'] ); ?>" alt="<?php echo esc_attr( $im_tint['alt'] ); ?>" loading="lazy"></a>
		</div>
	</div>
</section>

<!-- ===================== PROMISES + GIANT WORD ===================== -->
<section class="ab-promise">
	<div class="container">
		<div class="ab-promise__top">
			<h2 class="ab-h" data-reveal>Four promises <em>in every jar</em></h2>
			<ol class="ab-promise__list">
				<?php foreach ( $promises as $i => $pl ) : ?>
				<li data-reveal><span><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span><div><h3><?php echo esc_html( $pl[0] ); ?></h3><p><?php echo esc_html( $pl[1] ); ?></p></div></li>
				<?php endforeach; ?>
			</ol>
		</div>
	</div>
	<div class="ab-giant" aria-hidden="true"><span data-ab-giant>natural</span></div>
	<div class="container ab-promise__bottom">
		<a class="ab-frame ab-promise__a" href="<?php echo esc_url( $im_cream['url'] ); ?>" data-reveal><img src="<?php echo esc_url( $im_cream['src'] ); ?>" alt="<?php echo esc_attr( $im_cream['alt'] ); ?>" loading="lazy"></a>
		<a class="ab-frame ab-promise__b" href="<?php echo esc_url( $im_gel['url'] ); ?>" data-reveal><img src="<?php echo esc_url( $im_gel['src'] ); ?>" alt="<?php echo esc_attr( $im_gel['alt'] ); ?>" loading="lazy"></a>
		<div class="ab-promise__copy" data-reveal>
			<p class="ab-sm">Every formula is made to be gentle on skin and kind to the planet — nothing you would not use on your own family.</p>
			<a class="ab-btn ab-btn--ghost" href="<?php echo esc_url( $shop ); ?>"><span>Catalog</span></a>
		</div>
	</div>
</section>

<!-- ===================== CLOSING ===================== -->
<section class="ab-close">
	<?php if ( $im_hero['src'] ) : ?><img class="ab-close__img" src="<?php echo esc_url( $im_gel['src'] ); ?>" alt="" loading="lazy"><?php endif; ?>
	<div class="container ab-close__in" data-reveal>
		<img src="<?php echo esc_url( sb_asset( 'img/logo-badge.png' ) ); ?>" alt="" width="84" height="84">
		<blockquote>Only exceptional, all-natural products — the kind we are happy to use on ourselves, our friends and our families.</blockquote>
		<a class="ab-btn ab-btn--light" href="<?php echo esc_url( $shop ); ?>"><span>Start your ritual</span><?php echo $arrow; // phpcs:ignore ?></a>
	</div>
</section>

<?php get_footer();
