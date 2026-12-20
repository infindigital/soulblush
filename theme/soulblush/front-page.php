<?php
/**
 * Home page.
 */
get_header();

$cats  = sb_categories();
$total = sb_product_total();

/* ---- hero slides: cut-out art ships with the theme, links resolve to real products ---- */
$slides = array(
	array( 'slug' => 'glow-serum-vitamin-c-hyaluronic-acid-15ml', 'short' => 'Glow serum', 'kicker' => 'Vitamin C · Hyaluronic acid', 'head' => 'Glow, <em>naturally.</em>', 'sub' => 'Our five-active glow serum for a brighter, plumper-looking finish.', 'bg' => '#f8e8a2' ),
	array( 'slug' => 'soulblush-stardust-skin-brightening-day-and-night-cream-60gm', 'short' => 'Stardust cream', 'kicker' => 'Day & night brightening', 'head' => 'Skin that <em>blushes.</em>', 'sub' => 'Alpha arbutin and COQ10 in one soft, brightening cream.', 'bg' => '#cfe3b4' ),
	array( 'slug' => 'orange-lip-balm', 'short' => 'Orange lip balm', 'kicker' => 'Lip care', 'head' => 'Soft lips, <em>sun-kissed.</em>', 'sub' => 'A nourishing balm made for pigmented, dry lips.', 'bg' => '#fbd5a6' ),
	array( 'slug' => 'soulblush-bulgarian-rose-petals-powder', 'short' => 'Rose petal powder', 'kicker' => 'Pure powders', 'head' => 'Pure petals, <em>pure skin.</em>', 'sub' => 'Finely milled Bulgarian rose petals for masks and rituals.', 'bg' => '#f1c8d3' ),
	array( 'slug' => 'soulblush-russian-blue-clay', 'short' => 'Russian blue clay', 'kicker' => 'Pure clays', 'head' => 'Reset with <em>mineral clay.</em>', 'sub' => 'Draws out impurities and leaves skin feeling fresh.', 'bg' => '#c6d9ec' ),
	array( 'slug' => 'soul-blush-watermelon-glow-mask-35gm', 'short' => 'Watermelon glow mask', 'kicker' => 'Hydrating gel mask', 'head' => 'A drink of <em>hydration.</em>', 'sub' => 'A cooling watermelon gel mask for tired, thirsty skin.', 'bg' => '#f6b9b3' ),
);
foreach ( $slides as $i => $s ) {
	$p = sb_product_by_slug( $s['slug'] );
	$slides[ $i ]['url']   = $p ? $p['url'] : sb_shop_url();
	$slides[ $i ]['price'] = $p ? $p['price'] : 0;
	$slides[ $i ]['img']   = $p ? $p['img_large'] : '';
	$slides[ $i ]['name']  = $p ? sb_title( $p['name'] ) : $s['short'];
}

/* ---- video reviews: add an mp4 URL (WordPress media library) as 'video' to play real review videos ---- */
$review_defs = array(
	array( 'slug' => 'natural-sunscreen-with-spf-50-60gm', 'video' => sb_asset( 'video/review-1.mp4' ), 'poster' => sb_asset( 'video/review-1.jpg' ) ),
	array( 'slug' => 'colrem-blush-liquid-lipstick', 'video' => sb_asset( 'video/review-2.mp4' ), 'poster' => sb_asset( 'video/review-2.jpg' ) ),
	array( 'slug' => 'soulblush-pure-glow-rice-skin-tint-bbcc-cream-35gm', 'video' => sb_asset( 'video/review-3.mp4' ), 'poster' => sb_asset( 'video/review-3.jpg' ) ),
	array( 'slug' => 'colrem-blush-liquid-lipstick-2', 'video' => sb_asset( 'video/review-4.mp4' ), 'poster' => sb_asset( 'video/review-4.jpg' ) ),
	array( 'slug' => 'colrem-blush-liquid-lipstick', 'video' => sb_asset( 'video/review-5.mp4' ), 'poster' => sb_asset( 'video/review-5.jpg' ) ),
	array( 'slug' => 'colrem-blush-liquid-lipstick-2', 'video' => sb_asset( 'video/review-6.mp4' ), 'poster' => sb_asset( 'video/review-6.jpg' ) ),
	array( 'slug' => 'soulblush-pure-glow-rice-skin-tint-bbcc-cream-35gm', 'video' => sb_asset( 'video/review-7.mp4' ), 'poster' => sb_asset( 'video/review-7.jpg' ) ),
	array( 'slug' => 'colrem-blush-liquid-lipstick', 'video' => sb_asset( 'video/review-8.mp4' ), 'poster' => sb_asset( 'video/review-8.jpg' ) ),
);
$reviews = array();
foreach ( $review_defs as $rd ) { $rp = sb_product_by_slug( $rd['slug'] ); if ( $rp ) { $reviews[] = array( 'product' => $rp, 'video' => $rd['video'], 'poster' => isset( $rd['poster'] ) ? $rd['poster'] : '', 'embed' => isset( $rd['embed'] ) ? $rd['embed'] : '' ); } }
?>

<!-- ===================== HERO SCENE ===================== -->
<?php get_template_part( 'template-parts/home-hero', null, array( 'slides' => $slides ) ); ?>

<!-- ===================== MISSION + CARDS ===================== -->
<?php get_template_part( 'template-parts/home-mission', null, array( 'best' => sb_products( array( 'limit' => 5, 'orderby' => 'popularity' ) ) ) ); ?>

<!-- ===================== VIDEO REVIEWS ===================== -->
<?php get_template_part( 'template-parts/home-reviews', null, array( 'reviews' => $reviews ) ); ?>

<!-- ===================== MARQUEE ===================== -->
<section class="sb-band" aria-hidden="true">
	<div class="sb-marquee sb-marquee--big" data-marquee data-speed="0.6">
		<div class="sb-marquee__track">
			<?php for ( $i = 0; $i < 2; $i++ ) : ?>
			<span class="sb-marquee__group">
				<span>Glycerites</span><svg class="ico"><use href="#b-leaf"/></svg>
				<span>Herbs</span><svg class="ico"><use href="#b-leaf"/></svg>
				<span>Essential oils</span><svg class="ico"><use href="#b-leaf"/></svg>
				<span>Pure clays</span><svg class="ico"><use href="#b-leaf"/></svg>
				<span>Rose &amp; saffron</span><svg class="ico"><use href="#b-leaf"/></svg>
			</span>
			<?php endfor; ?>
		</div>
	</div>
</section>

<!-- ===================== COLLECTIONS ===================== -->
<section class="sb-section sb-collections" id="collections">
	<div class="container">
		<header class="sb-head">
			<p class="eyebrow" data-reveal><span class="dot"></span>Shop by collection</p>
			<h2 class="sb-h2" data-split>Find your <em>ritual</em></h2>
			<p class="sb-head__aside" data-reveal>From a single glow serum to a full bridal kit — pick a collection and let your skin do the talking.</p>
		</header>
		<div class="sb-cats" data-stagger>
			<?php $cats = array_values( array_filter( $cats, function ( $c ) { return $c['count'] >= 2; } ) ); ?>
			<?php foreach ( $cats as $i => $c ) : ?>
			<a class="sb-cat" href="<?php echo esc_url( $c['url'] ); ?>" data-cursor="Explore" data-tilt>
				<span class="sb-cat__img"><img src="<?php echo esc_url( $c['img'] ); ?>" alt="" loading="lazy" decoding="async"></span>
				<span class="sb-cat__shade"></span>
				<span class="sb-cat__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
				<span class="sb-cat__info"><b><?php echo esc_html( $c['name'] ); ?></b><small><?php echo (int) $c['count']; ?> products</small></span>
				<span class="sb-cat__go"><?php sb_icon( 'arrow' ); ?></span>
			</a>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- ===================== PHILOSOPHY (scroll-scrubbed text) ===================== -->
<section class="sb-section sb-philo" id="story">
	<svg class="sb-philo__leaf sb-philo__leaf--1" data-parallax="-80" aria-hidden="true"><use href="#b-leaf"/></svg>
	<svg class="sb-philo__leaf sb-philo__leaf--2" data-parallax="60" aria-hidden="true"><use href="#b-leaf-d"/></svg>
	<svg class="sb-philo__sprig" data-parallax="-40" aria-hidden="true"><use href="#b-sprig"/></svg>
	<div class="container">
		<p class="eyebrow eyebrow--center" data-reveal><span class="dot"></span>Our philosophy</p>
		<p class="sb-philo__text" data-scrub>Skin that blushes naturally. We pair glycerites, herbs and essential oils — all formulated with eco-certified organic ingredients — so your routine feels like a ritual, not a chore.</p>
		<div class="sb-pillars" data-stagger>
			<article class="sb-pillar"><span class="n">01</span><?php sb_icon( 'drop' ); ?><h3>Glycerites</h3><p>Indulge your skin in the luxurious hydration of our glycerite elixirs.</p></article>
			<article class="sb-pillar"><span class="n">02</span><?php sb_icon( 'leaf' ); ?><h3>Herbs</h3><p>Immerse your skin in the healing embrace of nature with our herbal infusions.</p></article>
			<article class="sb-pillar"><span class="n">03</span><?php sb_icon( 'sparkle' ); ?><h3>Essential oils</h3><p>Turn your routine into a ritual of self-care, led by therapeutic aromas.</p></article>
		</div>
	</div>
</section>

<!-- ===================== SPOTLIGHT ===================== -->
<?php get_template_part( 'template-parts/home-spot', null, array( 'glow' => sb_product_by_slug( 'glow-serum-vitamin-c-hyaluronic-acid-15ml' ) ) ); ?>

<!-- ===================== POWDERS ===================== -->
<?php
$powder_slugs = array( 'multani-mitti', 'sidr-powder', 'beetroot-powder', 'soulblush-bulgarian-rose-petals-powder', 'soulblush-russian-blue-clay', 'soulblush-moroccan-nila-powder' );
$powders      = array();
foreach ( $powder_slugs as $sl ) { $pp = sb_product_by_slug( $sl ); if ( $pp ) { $pp['slug'] = $sl; $powders[] = $pp; } }
get_template_part( 'template-parts/home-powders', null, array( 'powders' => $powders ) );
?>

<!-- ===================== DUO BANNERS ===================== -->
<?php
$jr    = sb_product_by_slug( 'soulblush-juinor-care-saffy-and-soft-face-wash-120ml-2' );
$bride = sb_product_by_slug( 'bridal-kit' );
?>
<section class="sb-section sb-duo">
	<div class="container sb-duo__grid" data-stagger>
		<a class="sb-banner sb-banner--junior" href="<?php echo esc_url( add_query_arg( 'product_cat', 'junior-care', sb_shop_url() ) ); ?>" data-cursor="Explore">
			<span class="sb-banner__img"><?php if ( $jr ) : ?><img src="<?php echo esc_url( $jr['img_large'] ); ?>" alt="" loading="lazy"><?php endif; ?></span>
			<span class="sb-banner__txt"><small>Junior care</small><b>Saffy &amp; soft,<br>made for little skin</b><span class="btn btn--cream btn--sm"><span>Shop junior care</span><?php sb_icon( 'arrow' ); ?></span></span>
		</a>
		<a class="sb-banner sb-banner--bridal" href="<?php echo esc_url( $bride ? $bride['url'] : sb_shop_url() ); ?>" data-cursor="View">
			<span class="sb-banner__img"><?php if ( $bride ) : ?><img src="<?php echo esc_url( $bride['img_large'] ); ?>" alt="" loading="lazy"><?php endif; ?></span>
			<span class="sb-banner__txt"><small>Gifting</small><b>The bridal kit,<br>a glow to remember</b><span class="btn btn--cream btn--sm"><span>View the kit<?php echo $bride ? ' · ' . esc_html( sb_money( $bride['price'] ) ) : ''; ?></span><?php sb_icon( 'arrow' ); ?></span></span>
		</a>
	</div>
</section>

<!-- ===================== TESTIMONIALS ===================== -->
<section class="sb-section sb-voices">
	<div class="container">
		<header class="sb-head sb-head--center">
			<p class="eyebrow eyebrow--center" data-reveal><span class="dot"></span>Customer opinion</p>
			<h2 class="sb-h2" data-split>Kind words from <em>real skin</em></h2>
		</header>
		<div class="sb-voices__grid" data-stagger>
			<figure class="sb-quote">
				<svg class="sb-quote__mark"><use href="#i-quote"/></svg>
				<blockquote>I really felt so good with your products! I waited at least 2 months to see proper results — my skin has become super soft, the tan has faded a lot and some old marks I had have also lightened.</blockquote>
				<figcaption><span class="av">S</span><div><b>Seema</b><span>Deralakatte</span></div><span class="stars" aria-label="5 stars"><?php for ( $i = 0; $i < 5; $i++ ) { sb_icon( 'star' ); } ?></span></figcaption>
			</figure>
			<figure class="sb-quote">
				<svg class="sb-quote__mark"><use href="#i-quote"/></svg>
				<blockquote>The lip balm from Soulblush is really amazing. It moisturises my lips very well and I can clearly see the difference. I’m very happy — thank you so much!</blockquote>
				<figcaption><span class="av">W</span><div><b>Wahida</b><span>Mangalore, Karnataka</span></div><span class="stars" aria-label="5 stars"><?php for ( $i = 0; $i < 5; $i++ ) { sb_icon( 'star' ); } ?></span></figcaption>
			</figure>
		</div>
	</div>
</section>

<!-- ===================== APPOINTMENT CTA ===================== -->
<section class="sb-section sb-cta">
	<div class="container">
		<div class="sb-cta__panel" data-reveal="scale">
			<svg class="sb-cta__leaf sb-cta__leaf--1" data-parallax="-40" aria-hidden="true"><use href="#b-leaf"/></svg>
			<svg class="sb-cta__leaf sb-cta__leaf--2" data-parallax="50" aria-hidden="true"><use href="#b-leaf"/></svg>
			<img class="sb-cta__badge" src="<?php echo esc_url( sb_asset( 'img/logo-badge.png' ) ); ?>" alt="" width="120" height="120" loading="lazy">
			<p class="eyebrow eyebrow--light eyebrow--center"><span class="dot"></span>Treatments</p>
			<h2 class="sb-h2 sb-h2--light" data-split>Skin deserves a<br><em>personal touch</em></h2>
			<p class="lead lead--light">Book an appointment and let our experts match you with the right treatment and routine.</p>
			<div class="sb-cta__btns">
				<a class="btn btn--cream magnetic" href="<?php echo esc_url( home_url( '/book-appointment/' ) ); ?>"><span>Book an appointment</span><?php sb_icon( 'arrow' ); ?></a>
				<a class="btn btn--outline-light magnetic" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', sb_phone() ) ); ?>"><?php sb_icon( 'phone' ); ?><span><?php echo esc_html( sb_phone() ); ?></span></a>
			</div>
		</div>
	</div>
</section>

<?php get_footer();
