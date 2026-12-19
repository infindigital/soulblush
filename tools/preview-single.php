<?php
/** Static stand-in for a WooCommerce single product page (same markup/classes WooCommerce prints). */
$p    = sb_pv_card( $r );
$name = sb_title( $r['name'] );
get_header();
?>
<div class="sb-shop-wrap"><div class="container">
	<nav class="woocommerce-breadcrumb sb-crumbs"><a href="index.html">Home</a><span>/</span><a href="shop.html">Shop</a><span>/</span><a href="<?php echo esc_url( $p['cat_url'] ); ?>"><?php echo esc_html( $p['cat'] ); ?></a><span>/</span><b><?php echo esc_html( $name ); ?></b></nav>
	<div class="product type-product">
		<?php if ( $p['on_sale'] ) : ?><span class="onsale">Sale</span><?php endif; ?>
		<div class="woocommerce-product-gallery">
			<figure class="woocommerce-product-gallery__wrapper">
				<div class="woocommerce-product-gallery__image"><img id="sb-main-img" src="<?php echo esc_url( $r['images'][0] ); ?>" alt="<?php echo esc_attr( $name ); ?>"></div>
			</figure>
			<?php if ( count( $r['images'] ) > 1 ) : ?>
			<ol class="flex-control-nav flex-control-thumbs">
				<?php foreach ( $r['images'] as $i => $im ) : ?><li><img class="<?php echo 0 === $i ? 'flex-active' : ''; ?>" src="<?php echo esc_url( $im ); ?>" alt="" data-full="<?php echo esc_url( $im ); ?>"></li><?php endforeach; ?>
			</ol>
			<?php endif; ?>
		</div>
		<div class="summary entry-summary">
			<span class="eyebrow"><span class="dot"></span><?php echo esc_html( $p['cat'] ); ?></span>
			<h1 class="product_title entry-title"><?php echo esc_html( $name ); ?></h1>
			<p class="price"><?php echo $p['price_html']; // phpcs:ignore ?></p>
			<div class="woocommerce-product-details__short-description"><p><?php echo esc_html( mb_strimwidth( $r['desc'] ?: 'Made with eco-certified organic ingredients — natural care, crafted in Mangaluru.', 0, 260, '…' ) ); ?></p></div>
			<form class="cart" onsubmit="return false">
				<div class="quantity"><label class="screen-reader-text">Quantity</label><input type="number" class="input-text qty text" value="1" min="1" step="1" inputmode="numeric"></div>
				<button type="button" class="single_add_to_cart_button button alt" data-add="<?php echo (int) $r['id']; ?>" data-name="<?php echo esc_attr( $name ); ?>" data-price="<?php echo esc_attr( $r['price'] ); ?>" data-img="<?php echo esc_attr( $r['images'][0] ); ?>">Add to bag</button>
			</form>
			<?php get_template_part( 'template-parts/product-perks' ); ?>
			<div class="product_meta"><span>Category: <a href="<?php echo esc_url( $p['cat_url'] ); ?>"><?php echo esc_html( $p['cat'] ); ?></a></span></div>
		</div>
		<div class="woocommerce-tabs wc-tabs-wrapper">
			<ul class="tabs wc-tabs" role="tablist"><li class="description_tab active"><a href="#tab-description">Description</a></li><li class="shipping_tab"><a href="#tab-shipping">Shipping &amp; care</a></li></ul>
			<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--description panel" id="tab-description"><h2>Description</h2><p><?php echo esc_html( $r['desc'] ?: 'Natural, gentle and crafted with eco-certified organic ingredients.' ); ?></p></div>
			<div class="woocommerce-Tabs-panel panel" id="tab-shipping" hidden><h2>Shipping &amp; care</h2><p>Orders ship from Mangaluru, Karnataka. Store in a cool, dry place and always patch-test before first use. For questions call <?php echo esc_html( sb_phone() ); ?>.</p></div>
		</div>
		<section class="related products">
			<h2>You may also love</h2>
			<ul class="products columns-4 sb-grid">
				<?php $shown = 0; foreach ( sb_products( array( 'category' => $r['cat']['slug'], 'limit' => 6 ) ) as $rp ) : if ( $rp['id'] === $r['id'] ) { continue; } if ( ++$shown > 4 ) { break; } ?>
					<li class="product sb-li"><?php get_template_part( 'template-parts/product-card', null, array( 'p' => $rp ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		</section>
	</div>
</div></div>
<?php get_footer();
