<?php
/**
 * Soul Blush theme bootstrap.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'SB_VERSION', '1.1.17' );

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/woocommerce.php';
require_once get_template_directory() . '/inc/shipping.php';

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'soulblush', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 120, 'flex-width' => true, 'flex-height' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array(
		'primary' => __( 'Primary menu', 'soulblush' ),
		'footer'  => __( 'Footer menu', 'soulblush' ),
	) );
	add_image_size( 'sb-card', 640, 800, true );
} );

add_action( 'wp_enqueue_scripts', function () {
	$uri = get_template_directory_uri() . '/assets';
	$v   = SB_VERSION;

	wp_enqueue_style( 'soulblush-base', $uri . '/css/base.css', array(), $v );
	wp_enqueue_style( 'soulblush-home', $uri . '/css/home.css', array( 'soulblush-base' ), $v );
	wp_enqueue_style( 'soulblush-scene', $uri . '/css/scene.css', array( 'soulblush-home' ), $v );
	wp_enqueue_style( 'soulblush-shop', $uri . '/css/shop.css', array( 'soulblush-base' ), $v );
	wp_enqueue_style( 'soulblush-about', $uri . '/css/about.css', array( 'soulblush-base' ), $v );
	wp_enqueue_style( 'soulblush-contact', $uri . '/css/contact.css', array( 'soulblush-base' ), $v );

	wp_enqueue_script( 'gsap', $uri . '/js/vendor/gsap.min.js', array(), '3.15.1', true );
	wp_enqueue_script( 'gsap-scrolltrigger', $uri . '/js/vendor/ScrollTrigger.min.js', array( 'gsap' ), '3.15.1', true );
	wp_enqueue_script( 'lenis', $uri . '/js/vendor/lenis.min.js', array(), '1.3.32', true );
	wp_enqueue_script( 'soulblush-main', $uri . '/js/main.js', array( 'gsap', 'gsap-scrolltrigger', 'lenis' ), $v, true );

	wp_enqueue_script( 'soulblush-scene', $uri . '/js/scene.js', array( 'soulblush-main' ), $v, true );

	wp_localize_script( 'soulblush-main', 'SB', array(
		'ajax'   => admin_url( 'admin-ajax.php' ),
		'shop'   => sb_shop_url(),
		'cart'   => sb_cart_url(),
		'isHome' => is_front_page(),
	) );
}, 20 );

// Preload the two variable fonts so headings never flash.
add_action( 'wp_head', function () {
	$f = get_template_directory_uri() . '/assets/fonts/';
	foreach ( array( 'fraunces-latin-wght-normal.woff2', 'montserrat-latin-wght-normal.woff2' ) as $font ) {
		echo '<link rel="preload" href="' . esc_url( $f . $font ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	}
	echo '<meta name="theme-color" content="#1c472a">' . "\n";
	echo '<link rel="icon" href="' . esc_url( get_template_directory_uri() . '/assets/img/favicon.png' ) . '" type="image/png">' . "\n";
}, 1 );

// Add a class once JS runs so CSS can safely hide elements it will animate in.
add_action( 'wp_head', function () {
	echo '<script>document.documentElement.classList.add("js")</script>' . "\n";
}, 0 );
