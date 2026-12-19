<?php get_header(); ?>
<section class="sb-page-hero sb-404">
	<div class="container">
		<p class="eyebrow"><span class="dot"></span>404</p>
		<h1 class="sb-page-hero__title" data-split><?php esc_html_e( 'This leaf wandered off the branch.', 'soulblush' ); ?></h1>
		<p class="lead"><?php esc_html_e( 'The page you are looking for is not here — but plenty of natural glow is.', 'soulblush' ); ?></p>
		<a class="btn btn--primary magnetic" href="<?php echo esc_url( sb_shop_url() ); ?>"><?php esc_html_e( 'Back to the shop', 'soulblush' ); ?></a>
	</div>
	<?php sb_leaves( 8 ); ?>
</section>
<?php get_footer();
