<?php
$cats    = sb_categories();
$current = isset( $_GET['product_cat'] ) ? sanitize_title( wp_unslash( $_GET['product_cat'] ) ) : ( function_exists( 'is_product_category' ) && is_product_category() ? get_queried_object()->slug : '' ); // phpcs:ignore WordPress.Security.NonceVerification
$shop    = sb_shop_url();
?>
<div class="sb-filters" data-filters>
	<div class="sb-filters__pills" role="tablist">
		<a class="sb-pill<?php echo '' === $current ? ' is-active' : ''; ?>" href="<?php echo esc_url( $shop ); ?>" data-cat="all">All</a>
		<?php foreach ( $cats as $c ) : ?>
			<a class="sb-pill<?php echo $current === $c['slug'] ? ' is-active' : ''; ?>" href="<?php echo esc_url( $c['url'] ); ?>" data-cat="<?php echo esc_attr( $c['slug'] ); ?>"><?php echo esc_html( $c['name'] ); ?> <sup><?php echo (int) $c['count']; ?></sup></a>
		<?php endforeach; ?>
	</div>
	<div class="sb-filters__tools">
		<?php if ( function_exists( 'woocommerce_catalog_ordering' ) ) { woocommerce_catalog_ordering(); } ?>
	</div>
</div>
