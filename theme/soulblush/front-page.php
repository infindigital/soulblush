<?php
/**
 * Home page.
 */
get_header();

$cats  = sb_categories();
$total = sb_product_total();

/* ---- hero slides: cut-out art ships with the theme, links resolve to real products ---- */
$slides = array(
	array( 'slug' => 'soulblush-stardust-skin-brightening-day-and-night-cream-60gm', 'art' => 'stardust', 'sats' => array( 'gloss', 'serum' ), 'kicker' => 'Brightening · Day & night', 'name' => 'Stardust cream', 'sub' => 'Alpha arbutin + COQ10', 'tint' => '#dfeab0' ),
	array( 'slug' => 'multani-mitti', 'art' => 'multani', 'sats' => array( 'mist', 'orange' ), 'kicker' => 'Pure powders', 'name' => 'Multani Mitti', 'sub' => 'Pure, simple, beautiful', 'tint' => '#efdcb0' ),
	array( 'slug' => 'orange-lip-balm', 'art' => 'orange', 'sats' => array( 'nila', 'serum' ), 'kicker' => 'Lip care', 'name' => 'Orange lip balm', 'sub' => 'For pigmented lips', 'tint' => '#f6d9b0' ),
	array( 'slug' => 'rosemary-hair-mist-120ml', 'art' => 'mist', 'sats' => array( 'stardust', 'gloss' ), 'kicker' => 'Hair care', 'name' => 'Rosemary hair mist', 'sub' => '120 ml', 'tint' => '#cfe4c2' ),
);
foreach ( $slides as $i => $s ) {
	$p = sb_product_by_slug( $s['slug'] );
	$slides[ $i ]['url']   = $p ? $p['url'] : sb_shop_url();
	$slides[ $i ]['price'] = $p ? $p['price'] : 0;
}
?>

<!-- ===================== HERO ===================== -->
<section class="sb-hero" data-hero>
	<div class="sb-hero__bg" aria-hidden="true">
		<span class="sb-blob sb-blob--1"></span><span class="sb-blob sb-blob--2"></span><span class="sb-blob sb-blob--3"></span>
		<span class="sb-grain"></span>
	</div>
	<?php sb_leaves( 14 ); ?>

	<div class="container sb-hero__grid">
		<div class="sb-hero__copy">
			<p class="eyebrow" data-hero-in><span class="dot"></span>Natural skincare · Mangaluru</p>
			<h1 class="sb-hero__title" data-split="lines">
				<span class="line">Get your</span>
				<span class="line">natural skin</span>
				<span class="line"><em>in a natural</em> way.</span>
			</h1>
			<p class="lead" data-hero-in>Skin, hair, lip and body care made with eco-certified organic ingredients — glycerites, herbs and essential oils, bottled for a calmer, brighter you.</p>
			<div class="sb-hero__cta" data-hero-in>
				<a class="btn btn--primary magnetic" href="<?php echo esc_url( sb_shop_url() ); ?>"><span>Shop the collection</span><?php sb_icon( 'arrow' ); ?></a>
				<a class="btn btn--ghost magnetic" href="#bestsellers"><span>Best sellers</span></a>
			</div>
			<div class="sb-hero__ctrl" data-hero-in>
				<button class="sb-round" type="button" data-hero-prev aria-label="Previous"><?php sb_icon( 'arrow-l' ); ?></button>
				<button class="sb-round" type="button" data-hero-next aria-label="Next"><?php sb_icon( 'arrow' ); ?></button>
				<span class="sb-hero__count"><b data-hero-cur>01</b><i></i><span><?php echo esc_html( sprintf( '%02d', count( $slides ) ) ); ?></span></span>
				<span class="sb-hero__progress"><i data-hero-bar></i></span>
			</div>
		</div>

		<div class="sb-hero__stage" data-stage>
			<span class="sb-stage__orb" data-depth="8"></span>
			<span class="sb-stage__ring sb-stage__ring--1"></span>
			<span class="sb-stage__ring sb-stage__ring--2"></span>
			<svg class="sb-stage__sprig sb-stage__sprig--l" data-depth="22"><use href="#b-sprig"/></svg>
			<svg class="sb-stage__sprig sb-stage__sprig--r" data-depth="30"><use href="#b-sprig"/></svg>
			<svg class="sb-stage__leaf sb-stage__leaf--1" data-depth="40"><use href="#b-leaf"/></svg>
			<svg class="sb-stage__leaf sb-stage__leaf--2" data-depth="55"><use href="#b-leaf-d"/></svg>
			<svg class="sb-stage__leaf sb-stage__leaf--3" data-depth="26"><use href="#b-leaf"/></svg>
			<svg class="sb-stage__petal sb-stage__petal--1" data-depth="48"><use href="#b-petal"/></svg>
			<svg class="sb-stage__petal sb-stage__petal--2" data-depth="34"><use href="#b-petal"/></svg>

			<?php foreach ( $slides as $i => $s ) : ?>
			<figure class="sb-slide<?php echo 0 === $i ? ' is-active' : ''; ?>" data-slide data-tint="<?php echo esc_attr( $s['tint'] ); ?>">
				<img class="sb-slide__sat sb-slide__sat--a" data-depth="36" src="<?php echo esc_url( sb_asset( 'img/cut/' . $s['sats'][0] . '.webp' ) ); ?>" alt="" width="260" height="260">
				<img class="sb-slide__sat sb-slide__sat--b" data-depth="46" src="<?php echo esc_url( sb_asset( 'img/cut/' . $s['sats'][1] . '.webp' ) ); ?>" alt="" width="200" height="260">
				<img class="sb-slide__main" data-depth="18" src="<?php echo esc_url( sb_asset( 'img/cut/' . $s['art'] . '.webp' ) ); ?>" alt="<?php echo esc_attr( $s['name'] ); ?>" <?php echo 0 === $i ? 'fetchpriority="high"' : ''; ?>>
				<span class="sb-slide__shadow"></span>
				<figcaption class="sb-slide__card glass">
					<span class="k"><?php echo esc_html( $s['kicker'] ); ?></span>
					<b><?php echo esc_html( $s['name'] ); ?></b>
					<span class="s"><?php echo esc_html( $s['sub'] ); ?><?php if ( $s['price'] ) { echo ' · ' . esc_html( sb_money( $s['price'] ) ); } ?></span>
					<a href="<?php echo esc_url( $s['url'] ); ?>" class="go" aria-label="View <?php echo esc_attr( $s['name'] ); ?>"><?php sb_icon( 'arrow' ); ?></a>
				</figcaption>
			</figure>
			<?php endforeach; ?>
		</div>
	</div>

	<div class="container sb-hero__facts">
		<div class="sb-fact glass" data-hero-in><?php sb_icon( 'leaf' ); ?><div><b>Eco-certified organic</b><span>Every formula, every ingredient.</span></div></div>
		<div class="sb-fact glass" data-hero-in><?php sb_icon( 'flask' ); ?><div><b><span data-count="<?php echo (int) max( $total, 1 ); ?>">0</span>+ formulas</b><span>Crafted in small, mindful batches.</span></div></div>
		<div class="sb-fact glass" data-hero-in><?php sb_icon( 'sparkle' ); ?><div><b><span data-count="<?php echo (int) max( count( $cats ), 1 ); ?>">0</span> collections</b><span>Skin, hair, lips, body &amp; kids.</span></div></div>
	</div>
	<a class="sb-scrollcue" href="#collections" aria-label="Scroll"><span></span></a>
</section>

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

<!-- ===================== BEST SELLERS ===================== -->
<?php
$best = sb_products( array( 'limit' => 10, 'orderby' => 'popularity' ) );
?>
<section class="sb-section sb-best" id="bestsellers">
	<div class="container">
		<header class="sb-head sb-head--row">
			<div>
				<p class="eyebrow" data-reveal><span class="dot"></span>Best sellers</p>
				<h2 class="sb-h2" data-split>Loved <em>by skin</em>,<br>chosen by you</h2>
			</div>
			<div class="sb-head__ctrl" data-reveal>
				<button class="sb-round" type="button" data-rail-prev aria-label="Previous"><?php sb_icon( 'arrow-l' ); ?></button>
				<button class="sb-round" type="button" data-rail-next aria-label="Next"><?php sb_icon( 'arrow' ); ?></button>
			</div>
		</header>
	</div>
	<div class="sb-rail" data-rail>
		<ul class="sb-rail__track">
			<?php foreach ( $best as $p ) : ?>
				<li class="sb-rail__item"><?php get_template_part( 'template-parts/product-card', null, array( 'p' => $p ) ); ?></li>
			<?php endforeach; ?>
		</ul>
	</div>
	<div class="container"><div class="sb-rail__bar" aria-hidden="true"><i data-rail-bar></i></div></div>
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

<!-- ===================== SPOTLIGHT: GLOW SERUM ===================== -->
<?php $glow = sb_product_by_slug( 'glow-serum-vitamin-c-hyaluronic-acid-15ml' ); ?>
<section class="sb-section sb-spot">
	<div class="container sb-spot__grid">
		<div class="sb-spot__media" data-reveal="scale">
			<div class="sb-spot__arch">
				<?php if ( $glow ) : ?><img src="<?php echo esc_url( $glow['img_large'] ); ?>" alt="<?php echo esc_attr( sb_title( $glow['name'] ) ); ?>" loading="lazy" data-parallax-img><?php endif; ?>
			</div>
			<span class="sb-spot__badge"><svg class="ico"><use href="#i-sparkle"/></svg>Spotlight</span>
			<svg class="sb-spot__leaf" data-parallax="-50" aria-hidden="true"><use href="#b-leaf"/></svg>
			<svg class="sb-spot__leaf sb-spot__leaf--2" data-parallax="40" aria-hidden="true"><use href="#b-leaf-d"/></svg>
		</div>
		<div class="sb-spot__copy">
			<p class="eyebrow" data-reveal><span class="dot"></span>Glow serum</p>
			<h2 class="sb-h2" data-split>Five actives.<br><em>One</em> luminous finish.</h2>
			<ul class="sb-benefits" data-stagger>
				<li><b>Vitamin C</b><span>Hydrates and plumps up the skin.</span></li>
				<li><b>Niacinamide</b><span>Reduces hyperpigmentation.</span></li>
				<li><b>Hyaluronic acid</b><span>Improves skin firmness.</span></li>
				<li><b>Pineapple ceramides</b><span>Reduce dark spots.</span></li>
				<li><b>Vitamin B5</b><span>Maximises skin’s natural glow.</span></li>
			</ul>
			<div class="sb-spot__cta" data-reveal>
				<a class="btn btn--primary magnetic" href="<?php echo esc_url( $glow ? $glow['url'] : sb_shop_url() ); ?>"><span>Discover the serum</span><?php sb_icon( 'arrow' ); ?></a>
				<?php if ( $glow ) : ?><span class="sb-spot__price">from <?php echo esc_html( sb_money( $glow['price'] ) ); ?></span><?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- ===================== POWDERS (deep green) ===================== -->
<?php
$powder_slugs = array( 'multani-mitti', 'sidr-powder', 'beetroot-powder', 'soulblush-bulgarian-rose-petals-powder', 'soulblush-russian-blue-clay', 'soulblush-moroccan-nila-powder' );
$powders      = array();
foreach ( $powder_slugs as $sl ) { $pp = sb_product_by_slug( $sl ); if ( $pp ) { $powders[] = $pp; } }
?>
<?php if ( $powders ) : ?>
<section class="sb-section sb-dark sb-powders">
	<div class="sb-dark__leaves" aria-hidden="true"><svg><use href="#b-leaf"/></svg><svg><use href="#b-leaf"/></svg><svg><use href="#b-leaf"/></svg></div>
	<div class="container">
		<header class="sb-head sb-head--row">
			<div>
				<p class="eyebrow eyebrow--light" data-reveal><span class="dot"></span>From the earth</p>
				<h2 class="sb-h2" data-split>Pure powders &amp; <em>clays</em></h2>
			</div>
			<a class="btn btn--cream magnetic" href="<?php echo esc_url( add_query_arg( 'product_cat', 'skincare', sb_shop_url() ) ); ?>" data-reveal><span>See all skincare</span><?php sb_icon( 'arrow' ); ?></a>
		</header>
		<div class="sb-powders__grid" data-stagger>
			<?php foreach ( $powders as $p ) : ?>
				<?php get_template_part( 'template-parts/product-card', null, array( 'p' => $p ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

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
