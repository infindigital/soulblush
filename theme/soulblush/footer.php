</main>

<footer class="sb-footer">
	<div class="sb-footer__wave" aria-hidden="true">
		<svg viewBox="0 0 1440 120" preserveAspectRatio="none"><path d="M0 60C240 10 480 10 720 60s480 50 720 0V0H0z"/></svg>
	</div>
	<div class="container">
		<div class="sb-footer__top">
			<div class="sb-footer__brand">
				<img src="<?php echo esc_url( sb_asset( 'img/logo-badge.png' ) ); ?>" alt="Soul Blush" width="96" height="96" loading="lazy">
				<p class="sb-footer__tag">Get your natural skin<br>in a natural way.</p>
			</div>
			<nav class="sb-footer__col" aria-label="<?php esc_attr_e( 'Shop', 'soulblush' ); ?>">
				<h3><?php esc_html_e( 'Shop', 'soulblush' ); ?></h3>
				<a href="<?php echo esc_url( add_query_arg( 'product_cat', 'skincare', sb_shop_url() ) ); ?>">Skin care</a>
				<a href="<?php echo esc_url( add_query_arg( 'product_cat', 'hair-care', sb_shop_url() ) ); ?>">Hair care</a>
				<a href="<?php echo esc_url( add_query_arg( 'product_cat', 'lipcare', sb_shop_url() ) ); ?>">Lip care</a>
				<a href="<?php echo esc_url( add_query_arg( 'product_cat', 'body-care', sb_shop_url() ) ); ?>">Body care</a>
				<a href="<?php echo esc_url( add_query_arg( 'product_cat', 'junior-care', sb_shop_url() ) ); ?>">Junior care</a>
			</nav>
			<nav class="sb-footer__col" aria-label="<?php esc_attr_e( 'Help', 'soulblush' ); ?>">
				<h3><?php esc_html_e( 'Help', 'soulblush' ); ?></h3>
				<a href="<?php echo esc_url( home_url( '/track-order/' ) ); ?>">Track order</a>
				<a href="<?php echo esc_url( home_url( '/shipping-policy/' ) ); ?>">Shipping policy</a>
				<a href="<?php echo esc_url( home_url( '/refund-return-policy/' ) ); ?>">Refund &amp; return</a>
				<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy policy</a>
				<a href="<?php echo esc_url( home_url( '/terms-and-conditions/' ) ); ?>">Terms &amp; conditions</a>
			</nav>
			<div class="sb-footer__col sb-footer__contact">
				<h3><?php esc_html_e( 'Say hello', 'soulblush' ); ?></h3>
				<a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', sb_phone() ) ); ?>"><?php sb_icon( 'phone' ); echo esc_html( sb_phone() ); ?></a>
				<span><?php sb_icon( 'pin' ); ?>Mangaluru, Karnataka</span>
				<a class="btn btn--cream btn--sm magnetic" href="<?php echo esc_url( sb_book_url() ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Book an appointment', 'soulblush' ); ?><?php sb_icon( 'arrow' ); ?></a>
			</div>
		</div>
		<div class="sb-footer__giant" aria-hidden="true">Soul Blush</div>
		<div class="sb-footer__bottom">
			<span>© <?php echo esc_html( gmdate( 'Y' ) ); ?> Soulblush. All rights reserved.</span>
			<button class="sb-totop" type="button" data-top><?php esc_html_e( 'Back to top', 'soulblush' ); ?><?php sb_icon( 'arrow', 'up' ); ?></button>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
