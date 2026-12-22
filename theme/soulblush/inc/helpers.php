<?php
/**
 * Data helpers. Templates only talk to these functions, which return plain arrays.
 * Every function is wrapped in function_exists() so the static preview builder
 * (tools/preview-shim.php) can supply the same API from a JSON catalogue.
 */
if ( ! defined( 'ABSPATH' ) && ! defined( 'SB_PREVIEW' ) ) { exit; }

if ( ! function_exists( 'sb_asset' ) ) {
	function sb_asset( $path ) {
		return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
	}
}

if ( ! function_exists( 'sb_money' ) ) {
	/** Plain rupee formatting without trailing .00 */
	function sb_money( $n ) {
		$n = (float) $n;
		$s = ( floor( $n ) == $n ) ? number_format( $n, 0 ) : number_format( $n, 2 );
		return '₹' . $s;
	}
}

if ( ! function_exists( 'sb_shop_url' ) ) {
	function sb_shop_url() {
		return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' );
	}
}
if ( ! function_exists( 'sb_cart_url' ) ) {
	function sb_cart_url() {
		return function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/cart/' );
	}
}
if ( ! function_exists( 'sb_checkout_url' ) ) {
	function sb_checkout_url() {
		return function_exists( 'wc_get_checkout_url' ) ? wc_get_checkout_url() : home_url( '/checkout/' );
	}
}
if ( ! function_exists( 'sb_account_url' ) ) {
	function sb_account_url() {
		return function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : home_url( '/my-account/' );
	}
}
if ( ! function_exists( 'sb_cart_count' ) ) {
	function sb_cart_count() {
		return ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	}
}
if ( ! function_exists( 'sb_phone' ) ) {
	function sb_phone() { return '+91 7019775677'; }
}

if ( ! function_exists( 'sb_menu' ) ) {
	/** Primary navigation as [ [label, url, children[]], … ]. Uses the assigned WP menu, else sensible defaults. */
	function sb_menu() {
		$locations = get_nav_menu_locations();
		if ( ! empty( $locations['primary'] ) ) {
			$items = wp_get_nav_menu_items( $locations['primary'] );
			if ( $items ) {
				$out = array();
				foreach ( $items as $it ) {
					if ( ! $it->menu_item_parent ) {
						$out[ $it->ID ] = array( 'label' => $it->title, 'url' => $it->url, 'children' => array() );
					}
				}
				foreach ( $items as $it ) {
					if ( $it->menu_item_parent && isset( $out[ $it->menu_item_parent ] ) ) {
						$out[ $it->menu_item_parent ]['children'][] = array( 'label' => $it->title, 'url' => $it->url );
					}
				}
				return array_values( $out );
			}
		}
		$shop = sb_shop_url();
		$cat  = function ( $slug ) use ( $shop ) {
			return add_query_arg( 'product_cat', $slug, $shop );
		};
		return array(
			array( 'label' => 'Home', 'url' => home_url( '/' ), 'children' => array() ),
			array( 'label' => 'Shop', 'url' => $shop, 'children' => array(
				array( 'label' => 'Skin care', 'url' => $cat( 'skincare' ) ),
				array( 'label' => 'Body care', 'url' => $cat( 'body-care' ) ),
				array( 'label' => 'Lip care', 'url' => $cat( 'lipcare' ) ),
				array( 'label' => 'Hair care', 'url' => $cat( 'hair-care' ) ),
				array( 'label' => 'Junior care', 'url' => $cat( 'junior-care' ) ),
				array( 'label' => 'Organic makeup', 'url' => $cat( 'organic-makeup' ) ),
			) ),
			array( 'label' => 'About us', 'url' => home_url( '/about-us/' ), 'children' => array() ),
			array( 'label' => 'Treatments', 'url' => home_url( '/treatments/' ), 'children' => array() ),
			array( 'label' => 'Contact', 'url' => home_url( '/contact-us/' ), 'children' => array() ),
		);
	}
}

/* ------------------------------------------------------------------ */
/* Product data (WooCommerce → plain arrays)                           */
/* ------------------------------------------------------------------ */

if ( ! function_exists( 'sb_normalize_product' ) ) {
	function sb_normalize_product( $p ) {
		if ( ! $p instanceof WC_Product ) { return null; }
		$img_id  = $p->get_image_id();
		$gallery = $p->get_gallery_image_ids();
		$cats    = get_the_terms( $p->get_id(), 'product_cat' );
		$cat     = ( $cats && ! is_wp_error( $cats ) ) ? $cats[0] : null;

		ob_start();
		woocommerce_template_loop_add_to_cart();
		$add = ob_get_clean();

		return array(
			'id'        => $p->get_id(),
			'slug'      => $p->get_slug(),
			'name'      => $p->get_name(),
			'url'       => get_permalink( $p->get_id() ),
			'price'     => (float) $p->get_price(),
			'regular'   => (float) $p->get_regular_price(),
			'on_sale'   => $p->is_on_sale(),
			'price_html'=> $p->get_price_html(),
			'cat'       => $cat ? $cat->name : '',
			'cat_url'   => $cat ? get_term_link( $cat ) : '',
			'img'       => $img_id ? wp_get_attachment_image_url( $img_id, 'woocommerce_thumbnail' ) : wc_placeholder_img_src(),
			'img_hover' => ! empty( $gallery ) ? wp_get_attachment_image_url( $gallery[0], 'woocommerce_thumbnail' ) : '',
			'img_large' => $img_id ? wp_get_attachment_image_url( $img_id, 'large' ) : wc_placeholder_img_src(),
			'add_html'  => $add,
			'type'      => $p->get_type(),
		);
	}
}

if ( ! function_exists( 'sb_products' ) ) {
	/**
	 * @param array $args { limit, category (slug), orderby (popularity|date|price|rand), exclude (ids), include (ids) }
	 */
	function sb_products( $args = array() ) {
		if ( ! function_exists( 'wc_get_products' ) ) { return array(); }
		$q = array(
			'status'  => 'publish',
			'limit'   => isset( $args['limit'] ) ? (int) $args['limit'] : 8,
			'orderby' => isset( $args['orderby'] ) ? $args['orderby'] : 'date',
			'order'   => 'DESC',
		);
		if ( 'popularity' === $q['orderby'] ) { $q['orderby'] = 'meta_value_num'; $q['meta_key'] = 'total_sales'; }
		if ( ! empty( $args['category'] ) ) { $q['category'] = (array) $args['category']; }
		if ( ! empty( $args['exclude'] ) )  { $q['exclude']  = (array) $args['exclude']; }
		if ( ! empty( $args['include'] ) )  { $q['include']  = (array) $args['include']; }
		$out = array();
		foreach ( wc_get_products( $q ) as $p ) { $out[] = sb_normalize_product( $p ); }
		return $out;
	}
}

if ( ! function_exists( 'sb_product_by_slug' ) ) {
	function sb_product_by_slug( $slug ) {
		if ( ! function_exists( 'wc_get_products' ) ) { return null; }
		$r = wc_get_products( array( 'name' => $slug, 'limit' => 1, 'status' => 'publish' ) );
		return $r ? sb_normalize_product( $r[0] ) : null;
	}
}

if ( ! function_exists( 'sb_categories' ) ) {
	/** Top-level product categories with a representative image. */
	function sb_categories() {
		if ( ! taxonomy_exists( 'product_cat' ) ) { return array(); }
		$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => true, 'parent' => 0, 'orderby' => 'count', 'order' => 'DESC' ) );
		$out   = array();
		foreach ( (array) $terms as $t ) {
			if ( 'uncategorized' === $t->slug ) { continue; }
			$thumb = get_term_meta( $t->term_id, 'thumbnail_id', true );
			$img   = $thumb ? wp_get_attachment_image_url( $thumb, 'large' ) : '';
			if ( ! $img ) {
				$first = wc_get_products( array( 'category' => array( $t->slug ), 'limit' => 1, 'status' => 'publish' ) );
				if ( $first ) { $img = wp_get_attachment_image_url( $first[0]->get_image_id(), 'large' ); }
			}
			$out[] = array( 'name' => $t->name, 'slug' => $t->slug, 'count' => (int) $t->count, 'url' => get_term_link( $t ), 'img' => $img );
		}
		return $out;
	}
}

if ( ! function_exists( 'sb_product_total' ) ) {
	function sb_product_total() {
		$c = wp_count_posts( 'product' );
		return isset( $c->publish ) ? (int) $c->publish : 0;
	}
}

/* ------------------------------------------------------------------ */
/* Small markup helpers                                                */
/* ------------------------------------------------------------------ */

if ( ! function_exists( 'sb_leaves' ) ) {
	/** Decorative floating leaves, animated by main.js. */
	function sb_leaves( $n = 8 ) {
		echo '<div class="sb-leaves" aria-hidden="true" data-leaves="' . (int) $n . '"></div>';
	}
}

if ( ! function_exists( 'sb_icon' ) ) {
	function sb_icon( $name, $class = '' ) {
		echo '<svg class="ico ' . esc_attr( $class ) . '" aria-hidden="true" focusable="false"><use href="#i-' . esc_attr( $name ) . '"/></svg>';
	}
}

if ( ! function_exists( 'sb_title' ) ) {
	/** Tidy long catalogue names for display: drop brand prefix and size/spec tails. */
	function sb_title( $name ) {
		$n = html_entity_decode( $name, ENT_QUOTES, 'UTF-8' );
		$n = preg_replace( '/^\s*(soul\s*blush\s*)+/i', '', $n );
		$n = preg_replace( '/^\s*(juinor|junior)\s*care\s*/i', 'Junior care ', $n );
		$parts = preg_split( '/\s*\|\s*/', $n );
		$n = trim( $parts[0] );
		$n = preg_replace( '/\s*\((?:[^)]*)\)\s*$/', '', $n );
		$n = preg_replace( '/\s{2,}/', ' ', $n );
		return $n ? ( function_exists( 'mb_strtoupper' ) ? mb_strtoupper( mb_substr( $n, 0, 1 ) ) . mb_substr( $n, 1 ) : ucfirst( $n ) ) : $name;
	}
}


/** Latest published blog posts for the home page; empty array when there are none. */
if ( ! function_exists( 'sb_latest_posts' ) ) {
	function sb_latest_posts( $n = 2 ) {
		$q   = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => (int) $n, 'ignore_sticky_posts' => true, 'no_found_rows' => true ) );
		$out = array();
		while ( $q->have_posts() ) {
			$q->the_post();
			$cats  = get_the_category();
			$out[] = array(
				'url'   => get_permalink(),
				'title' => get_the_title(),
				'img'   => get_the_post_thumbnail_url( get_the_ID(), 'large' ),
				'cat'   => $cats ? $cats[0]->name : '',
			);
		}
		wp_reset_postdata();
		return $out;
	}
}

/** Booking button: link + label are editable in Appearance → Customize → Booking button. */
if ( ! function_exists( 'sb_book_url' ) ) {
	function sb_book_url() {
		return trim( (string) get_theme_mod( 'sb_book_url', home_url( '/book-appointment/' ) ) );
	}
	function sb_book_label() {
		$l = trim( (string) get_theme_mod( 'sb_book_label', 'Book an appointment' ) );
		return $l ? $l : 'Book an appointment';
	}
}

/** Contact details: editable in Appearance → Customize → Contact details. */
if ( ! function_exists( 'sb_contact_email' ) ) {
	function sb_contact_email() { return sanitize_email( get_theme_mod( 'sb_contact_email', 'soulblush777@gmail.com' ) ); }
	function sb_contact_phone() { return trim( (string) get_theme_mod( 'sb_contact_phone', '+91 7019775677' ) ); }
	function sb_contact_address() { return trim( (string) get_theme_mod( 'sb_contact_address', 'Mangalore' ) ); }
}
