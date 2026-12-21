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
$hp = function_exists( 'sb_product_by_slug' ) ? sb_product_by_slug( 'soulblush-goatmilk-cleansing-milk' ) : null;
$chev = '<svg class="ct-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>';
?>
<main class="ct">
	<section class="ab-hero ct-hero">
		<?php if ( $hp && ! empty( $hp['img_large'] ) ) : ?><img class="ab-hero__img" src="<?php echo esc_url( $hp['img_large'] ); ?>" alt="" fetchpriority="high"><?php endif; ?>
		<h1 class="ab-hero__word" aria-label="Contact Us"><span data-ab-word>Contact</span></h1>
	</section>
	<section class="ct-head container" data-reveal>
		<span class="ct-eyebrow">Get in touch</span>
		<h2 class="ct-title">We would love to <em>hear from you</em></h2>
	</section>

	<section class="ct-info">
		<div class="container ct-info__grid">
			<div class="ct-info__item">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
				<div><small>Our Email</small><a href="mailto:soulblush77@gmail.com">soulblush77@gmail.com</a></div>
			</div>
			<div class="ct-info__item">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/></svg>
				<div><small>Our phone number</small><a href="tel:+917019775677">+91 7019775677</a></div>
			</div>
			<div class="ct-info__item">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
				<div><small>Our Address</small><span>Mangalore</span></div>
			</div>
		</div>
	</section>

	<section class="ct-main">
		<div class="container ct-main__grid">
			<div class="ct-faq" data-reveal>
				<span class="ct-eyebrow">Information · Questions</span>
				<h2 class="ct-h">Frequently asked questions</h2>
				<div class="ct-acc">
					<?php foreach ( $faqs as $i => $f ) : ?>
					<div class="ct-acc__item<?php echo 0 === $i ? ' is-open' : ''; ?>">
						<button type="button" class="ct-acc__q" aria-expanded="<?php echo 0 === $i ? 'true' : 'false'; ?>"><span><?php echo esc_html( $f[0] ); ?></span><?php echo $chev; // phpcs:ignore ?></button>
						<div class="ct-acc__a"><div><p><?php echo esc_html( $f[1] ); ?></p></div></div>
					</div>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="ct-form" data-reveal>
				<span class="ct-eyebrow">Information · About us</span>
				<h2 class="ct-h">Contact us for any questions</h2>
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
