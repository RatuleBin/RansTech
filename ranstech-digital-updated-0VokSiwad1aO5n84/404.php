<?php
/**
 * 404 template.
 */
get_header(); ?>
<main id="top" class="rt-content">
	<div class="container">
		<h1>Page not found</h1>
		<div class="entry">
			<p>That page doesn&rsquo;t exist. <a href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to the home page</a>.</p>
		</div>
	</div>
</main>
<?php get_footer();
