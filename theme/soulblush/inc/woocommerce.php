<?php
/**
 * WooCommerce integration: layout hooks, ajax fragments, shop UI.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! class_exists( 'WooCommerce' ) ) { return; }

// We ship complete styling (assets/css/shop.css), so drop the stock WooCommerce stylesheets.
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

add_filter( 'loop_shop_columns', function () { return 4; } );
add_filter( 'loop_shop_per_page', function () { return 16; } );
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );

// Replace the default content wrappers.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
add_filter( 'woocommerce_show_page_title', '__return_false' );
remove_action( 'woocommerce_archive_description', 'woocommerce_taxonomy_archive_description', 10 );
remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );

add_action( 'woocommerce_before_main_content', function () {
	if ( is_shop() || is_product_taxonomy() ) {
		get_template_part( 'template-parts/shop-hero' );
	}
	echo '<div class="sb-shop-wrap"><div class="container">';
}, 10 );
add_action( 'woocommerce_after_main_content', function () {
	echo '</div></div>';
}, 10 );

// Filter pills above the loop.
add_action( 'woocommerce_before_shop_loop', function () {
	get_template_part( 'template-parts/shop-filters' );
}, 5 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );

// Breadcrumb above the single product.
add_action( 'woocommerce_before_single_product', 'woocommerce_breadcrumb', 5 );

// Single product extras.
add_action( 'woocommerce_single_product_summary', function () {
	get_template_part( 'template-parts/product-perks' );
}, 45 );
add_filter( 'woocommerce_product_get_rating_html', function ( $html ) { return $html; } );

// Related products heading.
add_filter( 'woocommerce_product_related_products_heading', function () {
	return __( 'You may also love', 'soulblush' );
} );

// Cart count + mini cart refresh via WooCommerce fragments.
add_filter( 'woocommerce_add_to_cart_fragments', function ( $fragments ) {
	$n = sb_cart_count();
	$fragments['span.sb-cart-count'] = '<span class="sb-cart-count' . ( $n ? ' has-items' : '' ) . '" data-count="' . (int) $n . '">' . (int) $n . '</span>';
	$fragments['span.sb-drawer-count'] = '<span class="sb-drawer-count">' . (int) $n . '</span>';
	return $fragments;
} );

// Make the loop add-to-cart button read nicely inside cards.
add_filter( 'woocommerce_product_add_to_cart_text', function ( $text, $product ) {
	return $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() ? __( 'Add to bag', 'soulblush' ) : $text;
}, 10, 2 );
add_filter( 'woocommerce_product_single_add_to_cart_text', function () {
	return __( 'Add to bag', 'soulblush' );
} );

// Wrap the single-product image gallery + summary in a stable layout container.
add_filter( 'body_class', function ( $c ) {
	$c[] = 'sb-wc';
	return $c;
} );

/* ---- About Us page: always use the About template, and create the page if it is missing ---- */
add_filter( 'template_include', function ( $tpl ) {
	// No Contact page exists yet: serve the Contact design at /contact-us/ anyway.
	if ( is_404() ) {
		$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' ); // phpcs:ignore
		$base = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
		if ( $base && 0 === strpos( $path, $base ) ) { $path = trim( substr( $path, strlen( $base ) ), '/' ); }
		$file = get_template_directory() . '/page-contact-us.php';
		if ( in_array( $path, array( 'contact-us', 'contact' ), true ) && file_exists( $file ) ) {
			global $wp_query;
			$wp_query->is_404 = false;
			status_header( 200 );
			return $file;
		}
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$contact = get_template_directory() . '/page-contact-us.php';
		if ( ( 0 === strpos( $slug, 'contact' ) || 'contact us' === strtolower( trim( get_the_title( get_queried_object_id() ) ) ) ) && file_exists( $contact ) ) {
			return $contact;
		}
		if ( 0 === strpos( $slug, 'about' ) || 'about us' === strtolower( trim( get_the_title( get_queried_object_id() ) ) ) ) {
			$about = get_template_directory() . '/page-about-us.php';
			if ( file_exists( $about ) ) {
				return $about;
			}
		}
	}
	return $tpl;
}, 99 );

add_action( 'init', function () {
	if ( get_option( 'sb_pages_checked_v2' ) ) {
		return;
	}
	update_option( 'sb_pages_checked_v2', 1 );
	if ( ! get_page_by_path( 'contact-us' ) && ! get_page_by_path( 'contact' ) ) {
		wp_insert_post( array( 'post_title' => 'Contact Us', 'post_name' => 'contact-us', 'post_status' => 'publish', 'post_type' => 'page' ) );
	}
	$existing = get_page_by_path( 'about-us' );
	if ( ! $existing ) {
		wp_insert_post( array(
			'post_title'  => 'About Us',
			'post_name'   => 'about-us',
			'post_status' => 'publish',
			'post_type'   => 'page',
		) );
	} elseif ( 'publish' !== $existing->post_status ) {
		wp_update_post( array( 'ID' => $existing->ID, 'post_status' => 'publish' ) );
	}
	flush_rewrite_rules( false );
} );

/* ---- Contact form handler ---- */
function sb_handle_contact() {
	$back = wp_get_referer() ? remove_query_arg( 'sb_contact', wp_get_referer() ) : home_url( '/' );
	if ( ! isset( $_POST['sb_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sb_contact_nonce'] ) ), 'sb_contact' ) || ! empty( $_POST['sb_website'] ) ) {
		wp_safe_redirect( add_query_arg( 'sb_contact', 'error', $back ) );
		exit;
	}
	$name  = sanitize_text_field( wp_unslash( $_POST['sb_name'] ?? '' ) );
	$email = sanitize_email( wp_unslash( $_POST['sb_email'] ?? '' ) );
	$phone = sanitize_text_field( wp_unslash( $_POST['sb_phone'] ?? '' ) );
	$comp  = sanitize_text_field( wp_unslash( $_POST['sb_company'] ?? '' ) );
	$msg   = sanitize_textarea_field( wp_unslash( $_POST['sb_message'] ?? '' ) );
	if ( ! $name || ! is_email( $email ) || ! $msg ) {
		wp_safe_redirect( add_query_arg( 'sb_contact', 'error', $back ) );
		exit;
	}
	$to   = apply_filters( 'sb_contact_recipient', sb_contact_email() ? sb_contact_email() : get_option( 'admin_email' ) );
	$body = "Name: $name\nEmail: $email\nPhone: $phone\nCompany: $comp\n\n$msg";
	$ok   = wp_mail( $to, 'Soul Blush website enquiry from ' . $name, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );
	wp_safe_redirect( add_query_arg( 'sb_contact', $ok ? 'sent' : 'error', $back ) );
	exit;
}
add_action( 'admin_post_nopriv_sb_contact', 'sb_handle_contact' );
add_action( 'admin_post_sb_contact', 'sb_handle_contact' );

/* ---- Customizer: booking button link ---- */
add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'sb_booking', array( 'title' => __( 'Booking button', 'soulblush' ), 'priority' => 30, 'description' => __( 'The "Book an appointment" button in the header and on the Contact page. Leave the link empty to hide the button.', 'soulblush' ) ) );
	$wp->add_setting( 'sb_book_url', array( 'default' => 'https://wa.aisensy.com/aab9x9', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp->add_control( 'sb_book_url', array( 'section' => 'sb_booking', 'label' => __( 'Booking link (WhatsApp / any URL)', 'soulblush' ), 'type' => 'url' ) );
	$wp->add_setting( 'sb_book_label', array( 'default' => 'Book an appointment', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp->add_control( 'sb_book_label', array( 'section' => 'sb_booking', 'label' => __( 'Button text', 'soulblush' ), 'type' => 'text' ) );
} );

/* ---- Customizer: Google Analytics ---- */
add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'sb_analytics', array( 'title' => __( 'Google Analytics', 'soulblush' ), 'priority' => 31, 'description' => __( 'Paste your GA4 Measurement ID (looks like G-XXXXXXXXXX). Leave empty to turn tracking off.', 'soulblush' ) ) );
	$wp->add_setting( 'sb_ga_id', array(
		'default'           => '',
		'sanitize_callback' => function ( $v ) {
			$v = strtoupper( trim( (string) $v ) );
			return preg_match( '/^(G|UA|AW)-[A-Z0-9-]+$/', $v ) ? $v : '';
		},
	) );
	$wp->add_control( 'sb_ga_id', array( 'section' => 'sb_analytics', 'label' => __( 'Measurement ID', 'soulblush' ), 'type' => 'text', 'input_attrs' => array( 'placeholder' => 'G-XXXXXXXXXX' ) ) );
} );

add_action( 'wp_head', function () {
	$id = (string) get_theme_mod( 'sb_ga_id', '' );
	if ( ! $id || is_customize_preview() ) {
		return;
	}
	?>
<script async src="https://www.googletagmanager.com/gtag/js?id=<?php echo esc_attr( $id ); ?>"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','<?php echo esc_js( $id ); ?>');</script>
	<?php
}, 1 );

/* ---- Customizer: contact details (Contact page + enquiry form recipient) ---- */
add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'sb_contact', array( 'title' => __( 'Contact details', 'soulblush' ), 'priority' => 32, 'description' => __( 'Shown on the Contact page. Enquiries from the contact form are emailed to the address below.', 'soulblush' ) ) );
	$wp->add_setting( 'sb_contact_email', array( 'default' => 'soulblush777@gmail.com', 'sanitize_callback' => 'sanitize_email' ) );
	$wp->add_control( 'sb_contact_email', array( 'section' => 'sb_contact', 'label' => __( 'Email', 'soulblush' ), 'type' => 'email' ) );
	$wp->add_setting( 'sb_contact_phone', array( 'default' => '+91 7019775677', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp->add_control( 'sb_contact_phone', array( 'section' => 'sb_contact', 'label' => __( 'Phone number', 'soulblush' ), 'type' => 'text' ) );
	$wp->add_setting( 'sb_contact_address', array( 'default' => 'Mangalore', 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp->add_control( 'sb_contact_address', array( 'section' => 'sb_contact', 'label' => __( 'Address', 'soulblush' ), 'type' => 'text' ) );
} );
