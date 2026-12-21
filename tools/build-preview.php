<?php
/**
 * Render the static preview: php tools/build-preview.php
 * Pages are produced by the real theme templates (header.php, front-page.php, footer.php …).
 */
require __DIR__ . '/preview-shim.php';
@mkdir( __DIR__ . '/../preview', 0777, true );

/* ---- Home ---- */
sb_render( 'index.html', 'Soul Blush — Get your natural skin in a natural way', 'home page-template-front-page', function () {
	include get_template_directory() . '/front-page.php';
} );

/* ---- About ---- */
sb_render( 'about-us.html', 'About Us — Soul Blush', 'page page-template', function () {
	include get_template_directory() . '/page-about-us.php';
} );
sb_render( 'contact-us.html', 'Contact Us — Soul Blush', 'page page-template', function () {
	include get_template_directory() . '/page-contact-us.php';
} );

/* ---- Shop (all products; filtering/sorting is done client-side in the preview) ---- */
sb_render( 'shop.html', 'Shop — Soul Blush', 'post-type-archive-product woocommerce woocommerce-page', function () {
	get_header();
	get_template_part( 'template-parts/shop-hero' );
	echo '<div class="sb-shop-wrap"><div class="container">';
	get_template_part( 'template-parts/shop-filters' );
	echo '<ul class="products columns-4 sb-grid" data-preview-grid>';
	foreach ( sb_catalogue() as $r ) {
		$p = sb_pv_card( $r );
		echo '<li class="product sb-li" data-cats="' . esc_attr( $p['cat_slug'] ) . '" data-price="' . esc_attr( $p['price'] ) . '" data-name="' . esc_attr( strtolower( $p['name'] ) ) . '">';
		get_template_part( 'template-parts/product-card', null, array( 'p' => $p ) );
		echo '</li>';
	}
	echo '</ul><p class="sb-noresults" hidden>Nothing matched — try another collection.</p></div></div>';
	get_footer();
} );

/* ---- Single products ---- */
foreach ( sb_catalogue() as $slug => $r ) {
	sb_render( 'product-' . $slug . '.html', sb_title( $r['name'] ) . ' — Soul Blush', 'single-product woocommerce woocommerce-page', function () use ( $r ) {
		include __DIR__ . '/preview-single.php';
	} );
}
echo "done.\n";
