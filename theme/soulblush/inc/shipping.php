<?php
/**
 * Shipping charges (replaces the old "Code Snippets" plugin snippet).
 *
 * Rules (same as the snippet that was in use):
 *  - exactly 1 item in the bag ............ single-item charge (default ₹65)
 *  - any product with quantity 2 or more .. bulk charge (default ₹90)
 *  - several different products, 1 each ... the normal Flat rate set in WooCommerce → Settings → Shipping
 * Only the "Flat rate" method is changed. Amounts are editable in Appearance → Customize → Shipping charges.
 */
defined( 'ABSPATH' ) || exit;

add_filter( 'woocommerce_package_rates', function ( $rates, $package ) {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return $rates;
	}

	$single = (float) get_theme_mod( 'sb_ship_single', 65 );
	$bulk   = (float) get_theme_mod( 'sb_ship_bulk', 90 );
	$count  = WC()->cart->get_cart_contents_count();
	$cost   = null;

	if ( 1 === $count ) {
		$cost = $single;
	} elseif ( $count >= 2 ) {
		foreach ( WC()->cart->get_cart() as $item ) {
			if ( (int) $item['quantity'] >= 2 ) {
				$cost = $bulk;
				break;
			}
		}
	}

	if ( null !== $cost ) {
		foreach ( $rates as $key => $rate ) {
			if ( 'flat_rate' === $rate->method_id ) {
				$rates[ $key ]->cost = $cost;
			}
		}
	}

	return $rates;
}, 10, 2 );

add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'sb_shipping', array(
		'title'       => __( 'Shipping charges', 'soulblush' ),
		'priority'    => 33,
		'description' => __( 'Flat-rate shipping amounts. One item in the bag = single-item charge. Any product with quantity 2 or more = bulk charge. Other carts use the Flat rate set in WooCommerce → Settings → Shipping.', 'soulblush' ),
	) );
	foreach ( array( 'sb_ship_single' => array( 65, __( 'Single-item charge', 'soulblush' ) ), 'sb_ship_bulk' => array( 90, __( 'Bulk charge (quantity 2 or more)', 'soulblush' ) ) ) as $id => $d ) {
		$wp->add_setting( $id, array( 'default' => $d[0], 'sanitize_callback' => function ( $v ) { return max( 0, (float) $v ); } ) );
		$wp->add_control( $id, array( 'section' => 'sb_shipping', 'label' => $d[1], 'type' => 'number', 'input_attrs' => array( 'min' => 0, 'step' => 1 ) ) );
	}
} );
