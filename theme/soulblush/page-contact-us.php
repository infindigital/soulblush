<?php
/**
 * Template Name: Contact Us
 *
 * Contact Us — info bar, FAQ accordion and enquiry form.
 * Used automatically for the page with the slug "contact-us" / "contact".
 */
defined( 'ABSPATH' ) || exit;
get_header();

$status = isset( $_GET['sb_contact'] ) ? sanitize_key( wp_unslash( $_GET['sb_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
$faqs   = array(
	array( 'Will I receive the same product that I see in the picture?', 'While we strive to provide accurate representations of our products through images, variations may occur due to factors such as screen resolution and lighting. Rest assured, we are committed to delivering products that meet or exceed your expectations. If you encounter any discrepancies, our customer support team is here to assist you with returns or exchanges to ensure your satisfaction.' ),
	array( 'How can I take appointment?', 'Booking an appointment is easy! You can schedule your appointment through our website by clicking on the "Book Now" button.' ),
	array( 'Are your skincare products available in physical stores, or is online purchase the only option?', 'Absolutely! You can find our premium skincare products both online and in carefully selected physical stores. Use our website\'s store locator for in-store availability near you. Any questions? Feel free to reach out to our dedicated customer support team. Achieve your skincare goals with ease, whether you\'re browsing online or in person. Happy pampering!' ),
	array( 'How long does it take to see results from skincare products?', 'Results vary based on individual factors and product specifics. Some notice improvements within weeks, while others may take longer. Consistency is key for the best outcome.' ),
);
$chev = '<svg class="ct-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
?>
<main class="ct">
	<!-- ===== Contact card: green details panel + form ===== -->
	<section class="ct-card-wrap">
		<div class="container">
			<div class="ct-card" data-reveal>
				<aside class="ct-side">
					<span class="ct-eyebrow">Information · About us</span>
					<h1 class="ct-h1">Contact us for <em>any questions</em></h1>
					<ul class="ct-list">
						<li><span class="ct-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><div><small>Our Email</small><a href="mailto:<?php echo esc_attr( sb_contact_email() ); ?>"><?php echo esc_html( sb_contact_email() ); ?></a></div></li>
						<li><span class="ct-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg></span><div><small>Our phone number</small><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', sb_contact_phone() ) ); ?>"><?php echo esc_html( sb_contact_phone() ); ?></a></div></li>
						<li><span class="ct-ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span><div><small>Our Address</small><span><?php echo esc_html( sb_contact_address() ); ?></span></div></li>
					</ul>
					<svg class="ct-leaf" viewBox="0 0 120 160" aria-hidden="true"><path d="M60 4C20 40 6 84 60 156 114 84 100 40 60 4z" fill="currentColor"/><path d="M60 30v120" stroke="#1c472a" stroke-width="2" fill="none" opacity=".35"/></svg>
				</aside>
				<div class="ct-formbox">
					<?php if ( 'sent' === $status ) : ?><p class="ct-note ct-note--ok">Thank you — your message has been sent. We will get back to you soon.</p><?php elseif ( 'error' === $status ) : ?><p class="ct-note ct-note--err">Sorry, something went wrong. Please fill in your name, a valid email and a message, then try again.</p><?php endif; ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="sb_contact">
						<?php wp_nonce_field( 'sb_contact', 'sb_contact_nonce' ); ?>
						<input type="text" name="sb_website" value="" tabindex="-1" autocomplete="off" class="ct-hp" aria-hidden="true">
						<div class="ct-row">
							<label>Your Name<input type="text" name="sb_name" required></label>
							<label>Your Email<input type="email" name="sb_email" required></label>
						</div>
						<div class="ct-row">
							<label>Phone Number<input type="tel" name="sb_phone"></label>
							<label>Company<input type="text" name="sb_company"></label>
						</div>
						<label>Your Message<textarea name="sb_message" rows="6" required></textarea></label>
						<button type="submit" class="ab-btn"><span>Ask a question</span></button>
					</form>
				</div>
			</div>
		</div>
	</section>

	<!-- ===== FAQ: centred, numbered ===== -->
	<section class="ct-faq-sec">
		<div class="container ct-faq-in">
			<div class="ct-faq-head" data-reveal>
				<span class="ct-eyebrow">Information · Questions</span>
				<h2 class="ct-h2">Frequently asked <em>questions</em></h2>
			</div>
			<div class="ct-acc" data-reveal>
				<?php foreach ( $faqs as $i => $f ) : ?>
				<div class="ct-acc__item<?php echo 0 === $i ? ' is-open' : ''; ?>">
					<button type="button" class="ct-acc__q" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>"><b><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></b><span><?php echo esc_html( $f[0] ); ?></span><?php echo $chev; // phpcs:ignore ?></button>
					<div class="ct-acc__a"><div><p><?php echo esc_html( $f[1] ); ?></p><?php if ( 1 === $i && sb_book_url() ) : ?><p class="ct-book"><a class="ab-btn" href="<?php echo esc_url( sb_book_url() ); ?>" target="_blank" rel="noopener"><span><?php echo esc_html( sb_book_label() ); ?></span></a></p><?php endif; ?></div></div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
</main>
<script>
document.querySelectorAll('.ct-acc__q').forEach(function (b) {
	b.addEventListener('click', function () {
		var it = b.parentNode, open = !it.classList.contains('is-open');
		it.classList.toggle('is-open', open);
		b.setAttribute('aria-expanded', open ? 'true' : 'false');
	});
});
</script>
<?php get_footer(); ?>
