<?php
/**
 * Loop item: renders the shared Soul Blush card.
 *
 * @package soulblush
 */
defined( 'ABSPATH' ) || exit;
global $product;
if ( empty( $product ) || ! $product->is_visible() ) { return; }
?>
<li <?php wc_product_class( 'sb-li', $product ); ?>>
	<?php get_template_part( 'template-parts/product-card', null, array( 'p' => sb_normalize_product( $product ) ) ); ?>
</li>
