<?php
/**
 * Minimal WordPress/WooCommerce stand-in so the *real* theme templates can be rendered to static HTML
 * (preview/*.html) from tools/data/products.json. Used only by tools/build-preview.php.
 */
define( 'SB_PREVIEW', true );
define( 'ABSPATH', __DIR__ . '/' );

$GLOBALS['sb_theme_dir']   = realpath( __DIR__ . '/../theme/soulblush' );
$GLOBALS['sb_body_class']  = '';
$GLOBALS['sb_catalogue']   = null;

/* ---------- escaping / i18n ---------- */
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_url( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' ); }
function esc_html__( $s ) { return esc_html( $s ); }
function esc_attr__( $s ) { return esc_attr( $s ); }
function esc_html_e( $s ) { echo esc_html( $s ); }
function esc_attr_e( $s ) { echo esc_attr( $s ); }
function __( $s ) { return $s; }
function _e( $s ) { echo $s; }
function wp_kses_post( $s ) { return $s; }
function wp_kses( $s, $allowed = array() ) { return $s; }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function sanitize_title( $s ) { return strtolower( preg_replace( '/[^a-z0-9-]+/i', '-', (string) $s ) ); }
function wp_unslash( $s ) { return $s; }
function html_entity_decode_wp( $s ) { return html_entity_decode( $s ); }

/* ---------- URLs ---------- */
function home_url( $p = '/' ) { if ( '/' === $p ) { return 'index.html'; } if ( 'about-us' === trim( $p, '/' ) ) { return 'about-us.html'; } if ( 'contact-us' === trim( $p, '/' ) ) { return 'contact-us.html'; } return '#' . trim( $p, '/' ); }
function get_template_directory() { return $GLOBALS['sb_theme_dir']; }
function get_template_directory_uri() { return '../theme/soulblush'; }
function add_query_arg( $k, $v = null, $url = null ) {
	if ( is_array( $k ) ) { $url = $v; $q = http_build_query( $k ); }
	else { $q = rawurlencode( $k ) . '=' . rawurlencode( $v ); }
	return $url . ( false === strpos( $url, '?' ) ? '?' : '&' ) . $q;
}
function sb_shop_url() { return 'shop.html'; }
function sb_cart_url() { return '#cart'; }
function sb_checkout_url() { return '#checkout'; }
function sb_account_url() { return '#account'; }
function sb_cart_count() { return 0; }
function get_nav_menu_locations() { return array(); }
function taxonomy_exists() { return true; }

/* ---------- WP template tags ---------- */
function language_attributes() { echo 'lang="en"'; }
function bloginfo( $k ) { echo 'charset' === $k ? 'UTF-8' : 'Soul Blush'; }
function get_bloginfo( $k ) { return 'Soul Blush'; }
function body_class( $c = '' ) { echo 'class="' . esc_attr( trim( $GLOBALS['sb_body_class'] . ' sb-wc ' . $c ) ) . '"'; }
function wp_body_open() {}
function get_header() { include get_template_directory() . '/header.php'; }
function get_footer() { include get_template_directory() . '/footer.php'; }
function get_template_part( $slug, $name = null, $args = array() ) {
	$f = get_template_directory() . '/' . $slug . ( $name ? '-' . $name : '' ) . '.php';
	if ( file_exists( $f ) ) { include $f; }
}
function wp_head() {
	$u = get_template_directory_uri() . '/assets';
	echo '<script>document.documentElement.classList.add("js")</script>' . "\n";
	foreach ( array( 'fraunces-latin-wght-normal.woff2', 'montserrat-latin-wght-normal.woff2' ) as $f ) {
		echo '<link rel="preload" href="' . $u . '/fonts/' . $f . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	echo '<meta name="theme-color" content="#1c472a">' . "\n";
	echo '<link rel="icon" href="' . $u . '/img/favicon.png" type="image/png">' . "\n";
	foreach ( array( 'base', 'home', 'scene', 'shop', 'about', 'contact' ) as $c ) { echo '<link rel="stylesheet" href="' . $u . '/css/' . $c . '.css">' . "\n"; }
	echo '<title>' . esc_html( $GLOBALS['sb_title'] ?? 'Soul Blush — Get your natural skin in a natural way' ) . '</title>' . "\n";
	echo '<meta name="description" content="Natural skincare, hair, lip and body care made with eco-certified organic ingredients — crafted in Mangaluru.">' . "\n";
}
function wp_footer() {
	$u = get_template_directory_uri() . '/assets';
	echo '<script>window.SB={preview:true};</script>' . "\n";
	foreach ( array( 'gsap.min.js', 'ScrollTrigger.min.js', 'lenis.min.js' ) as $s ) { echo '<script src="' . $u . '/js/vendor/' . $s . '"></script>' . "\n"; }
	echo '<script src="' . $u . '/js/preview.js"></script>' . "\n";
	echo '<script src="' . $u . '/js/main.js"></script>' . "\n";
	echo '<script src="' . $u . '/js/scene.js"></script>' . "\n";
}
function woocommerce_mini_cart() { echo '<div class="sb-preview-cart"></div>'; }
function woocommerce_catalog_ordering() {
	echo '<form class="woocommerce-ordering" onsubmit="return false"><select name="orderby" class="orderby" aria-label="Sort">'
		. '<option value="menu_order">Default sorting</option><option value="price">Price: low to high</option><option value="price-desc">Price: high to low</option><option value="title">Name: A–Z</option></select></form>';
}

/* ---------- catalogue ---------- */
function sb_catalogue() {
	if ( null !== $GLOBALS['sb_catalogue'] ) { return $GLOBALS['sb_catalogue']; }
	$raw = json_decode( file_get_contents( __DIR__ . '/data/products.json' ), true );
	$out = array();
	foreach ( $raw as $r ) {
		// Junior-care items are un-categorised in the public API; group them by name.
		$cat = $r['cats'] ? $r['cats'][0] : null;
		if ( ! $cat && preg_match( '/junior|juinor|saffy|barbie|cindrella/i', $r['name'] ) ) { $cat = array( 'name' => 'Junior Care', 'slug' => 'junior-care' ); }
		$r['cat'] = $cat ? $cat : array( 'name' => 'Skincare', 'slug' => 'skincare' );
		$out[ $r['slug'] ] = $r;
	}
	return $GLOBALS['sb_catalogue'] = $out;
}
function sb_pv_card( $r ) {
	$price = $r['price'];
	$imgs  = $r['images'];
	return array(
		'id' => $r['id'], 'name' => $r['name'], 'slug' => $r['slug'],
		'url' => 'product-' . $r['slug'] . '.html',
		'price' => $price, 'regular' => $r['regular'], 'on_sale' => $r['regular'] > $price,
		'price_html' => ( $r['regular'] > $price ? '<del>' . sb_money( $r['regular'] ) . '</del><ins>' . sb_money( $price ) . '</ins>' : '<span class="amount">' . sb_money( $price ) . '</span>' ),
		'cat' => $r['cat']['name'], 'cat_slug' => $r['cat']['slug'],
		'cat_url' => 'shop.html?product_cat=' . $r['cat']['slug'],
		'img' => $imgs[0], 'img_hover' => isset( $imgs[1] ) ? $imgs[1] : '', 'img_large' => $imgs[0],
		'add_html' => '<button type="button" class="sb-add" data-add="' . (int) $r['id'] . '" data-name="' . esc_attr( sb_title( $r['name'] ) ) . '" data-price="' . esc_attr( $price ) . '" data-img="' . esc_attr( $imgs[0] ) . '">Add to bag</button>',
		'type' => 'simple', 'raw' => $r,
	);
}
function sb_products( $args = array() ) {
	$cat = sb_catalogue();
	$best = array( 'glow-serum-vitamin-c-hyaluronic-acid-15ml', 'lavender-saffron-face-wash-2-0', 'natural-sunscreen-with-spf-50-60gm', 'soulblush-pure-organic-aloevera-gel-for-skin-and-hair', 'soulblush-vitamin-e-moisturizer-30gm', 'soulblush-stardust-skin-brightening-day-and-night-cream-60gm', 'soulblush-onion-seed-hair-oil-250ml', 'soulblush-pearl-milk-of-roses-moisturizer-60gm', 'orange-lip-balm', 'soulblush-kumkumadi-skinbrightening-toner-120ml' );
	$list = array();
	if ( isset( $args['orderby'] ) && 'popularity' === $args['orderby'] ) {
		foreach ( $best as $s ) { if ( isset( $cat[ $s ] ) ) { $list[] = $cat[ $s ]; } }
	} else { $list = array_values( $cat ); }
	if ( ! empty( $args['category'] ) ) {
		$cs = (array) $args['category'];
		$list = array_values( array_filter( $list, function ( $r ) use ( $cs ) { return in_array( $r['cat']['slug'], $cs, true ); } ) );
	}
	$list = array_slice( $list, 0, isset( $args['limit'] ) ? $args['limit'] : 8 );
	return array_map( 'sb_pv_card', $list );
}
function sb_product_by_slug( $slug ) { $c = sb_catalogue(); return isset( $c[ $slug ] ) ? sb_pv_card( $c[ $slug ] ) : null; }
function sb_product_total() { return count( sb_catalogue() ); }
function sb_categories() {
	$cat = sb_catalogue(); $by = array();
	foreach ( $cat as $r ) { $s = $r['cat']['slug']; if ( ! isset( $by[ $s ] ) ) { $by[ $s ] = array( 'name' => $r['cat']['name'], 'slug' => $s, 'count' => 0 ); } $by[ $s ]['count']++; }
	$img = array(
		'skincare' => 'soulblush-pearl-milk-of-roses-moisturizer-60gm', 'lipcare' => 'orange-lip-balm', 'body-care' => 'nila-glow-bar',
		'hair-care' => 'soulblush-onion-seed-intensive-rejuvenate-hair-serum-30ml', 'junior-care' => 'soulblush-juinor-care-saffy-and-soft-kids-moisturizer-avocadosaffron-35gm-2',
		'organic-makeup' => 'soulblush-colrem-blush-lip-gloss-oil', 'gifts' => 'bridal-kit',
	);
	foreach ( $by as $s => &$c ) {
		$c['url'] = 'shop.html?product_cat=' . $s;
		$c['img'] = isset( $img[ $s ], $cat[ $img[ $s ] ] ) ? $cat[ $img[ $s ] ]['images'][0] : '';
		if ( 'hair-care' === $s ) { $c['img'] = $cat[ $img[ $s ] ]['images'][0]; }
	}
	unset( $c );
	uasort( $by, function ( $a, $b ) { return $b['count'] <=> $a['count']; } );
	return array_values( $by );
}

/* ---------- theme helpers (after shim so function_exists() guards defer to the shim) ---------- */
// Preview has no blog posts → the home blog section renders nothing.
if ( ! function_exists( 'sb_latest_posts' ) ) { function sb_latest_posts( $n = 2 ) { return array(); } }
require get_template_directory() . '/inc/helpers.php';

/** Render a page to preview/<file>. */
function sb_render( $file, $title, $body_class, callable $content ) {
	$GLOBALS['sb_title'] = $title; $GLOBALS['sb_body_class'] = $body_class;
	ob_start(); $content(); $html = ob_get_clean();
	file_put_contents( __DIR__ . '/../preview/' . $file, $html );
	echo "wrote preview/$file (" . round( strlen( $html ) / 1024 ) . " KB)\n";
}

if ( ! function_exists( 'wp_list_pluck' ) ) { function wp_list_pluck( $list, $field ) { return array_map( function ( $r ) use ( $field ) { return $r[ $field ]; }, $list ); } }

if ( ! function_exists( 'admin_url' ) ) { function admin_url( $p = '' ) { return '#'; } }
if ( ! function_exists( 'wp_nonce_field' ) ) { function wp_nonce_field() {} }

if ( ! function_exists( 'get_theme_mod' ) ) { function get_theme_mod( $k, $d = '' ) { return $d; } }

if ( ! function_exists( 'sanitize_email' ) ) { function sanitize_email( $e ) { return trim( (string) $e ); } }
