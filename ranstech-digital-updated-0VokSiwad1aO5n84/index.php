<?php
/**
 * Fallback template (blog index, archives, search).
 */
get_header(); ?>
<main id="top" class="rt-content">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php while ( have_posts() ) : the_post(); ?>
				<article <?php post_class(); ?>>
					<h2 class="rt-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<div class="entry"><?php the_excerpt(); ?></div>
				</article>
			<?php endwhile; ?>
			<?php the_posts_pagination(); ?>
		<?php else : ?>
			<h1>Nothing found</h1>
			<div class="entry"><p>Sorry, no content matched your request.</p></div>
		<?php endif; ?>
	</div>
</main>
<?php get_footer();
