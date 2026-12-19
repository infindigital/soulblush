<?php get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
<section class="sb-page-hero">
	<div class="container">
		<p class="eyebrow"><span class="dot"></span><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
		<h1 class="sb-page-hero__title" data-split><?php the_title(); ?></h1>
	</div>
	<?php sb_leaves( 6 ); ?>
</section>
<div class="container sb-prose" data-reveal>
	<?php the_content(); ?>
</div>
<?php endwhile; ?>
<?php get_footer();
