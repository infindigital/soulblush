<?php
$title = 'Shop';
$desc  = 'Natural skin, hair, lip and body care — made with eco-certified organic ingredients.';
if ( function_exists( 'is_product_taxonomy' ) && is_product_taxonomy() ) {
	$t     = get_queried_object();
	$title = $t ? $t->name : $title;
	if ( $t && ! empty( $t->description ) ) { $desc = wp_strip_all_tags( $t->description ); }
}
if ( isset( $args['title'] ) ) { $title = $args['title']; }
?>
<section class="sb-page-hero sb-shop-hero">
	<div class="container">
		<nav class="sb-crumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a><span>/</span><a href="<?php echo esc_url( sb_shop_url() ); ?>">Shop</a><?php if ( 'Shop' !== $title ) : ?><span>/</span><b><?php echo esc_html( $title ); ?></b><?php endif; ?></nav>
		<h1 class="sb-page-hero__title" data-split><?php echo esc_html( $title ); ?></h1>
		<p class="lead" data-reveal><?php echo esc_html( $desc ); ?></p>
	</div>
	<?php sb_leaves( 9 ); ?>
</section>
