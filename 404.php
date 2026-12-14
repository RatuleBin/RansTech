<?php
/**
 * 404 template.
 *
 * A page that only says "not found" leaves the visitor with nothing to do, so
 * this one carries a search form and the three or four places people actually
 * want next.
 *
 * @package ranstech-digital
 */

get_header(); ?>

<main id="top" class="rt-main rt-main--404" tabindex="-1">
	<div class="container">
		<div class="rt-404">
			<p class="eyebrow"><?php esc_html_e( 'Error 404', 'ranstech-digital' ); ?></p>
			<h1 class="rt-404__title"><?php esc_html_e( 'That page has moved on', 'ranstech-digital' ); ?></h1>
			<p class="rt-404__lede"><?php esc_html_e( 'The link is broken or the page was renamed. Search below, or pick up from one of these.', 'ranstech-digital' ); ?></p>

			<?php get_search_form(); ?>

			<ul class="rt-404__links">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'ranstech-digital' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>"><?php esc_html_e( 'Case studies', 'ranstech-digital' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/tools/' ) ); ?>"><?php esc_html_e( 'Tools', 'ranstech-digital' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/youtube-seo/' ) ); ?>"><?php esc_html_e( 'YouTube SEO', 'ranstech-digital' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Get in touch', 'ranstech-digital' ); ?></a></li>
			</ul>
		</div>
	</div>
</main>
<?php
get_footer();
