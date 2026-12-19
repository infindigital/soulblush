<?php get_header(); ?>
<section class="sb-page-hero"><div class="container">
	<h1 class="sb-page-hero__title"><?php echo is_home() ? esc_html__( 'Journal', 'soulblush' ) : esc_html( get_the_archive_title() ); ?></h1>
</div></section>
<div class="container sb-prose">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
		<article <?php post_class( 'sb-post' ); ?>>
			<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php the_excerpt(); ?>
		</article>
	<?php endwhile; the_posts_pagination(); else : ?>
		<p><?php esc_html_e( 'Nothing here yet.', 'soulblush' ); ?></p>
	<?php endif; ?>
</div>
<?php get_footer();
