<?php
/**
 * Fallback template: the blog index, archives, author and search results.
 *
 * These pages had no <h1> and no page heading at all — the first thing on the
 * page was a card — and the content sat flush against the header because
 * .rt-content carried no padding outside the inner-page template. They now get
 * the same page header band as the rest of the site, a search form, a result
 * count, and a useful empty state.
 *
 * @package ranstech-digital
 */

get_header();

list( $rt_eyebrow, $rt_title, $rt_lede ) = ranstech_archive_header();

$rt_found = (int) $GLOBALS['wp_query']->found_posts;

if ( is_search() ) {
	/* translators: %s: number of matching items. */
	$rt_count = sprintf( _n( '%s match', '%s matches', $rt_found, 'ranstech-digital' ), number_format_i18n( $rt_found ) );
} else {
	/* translators: %s: number of published items. */
	$rt_count = sprintf( _n( '%s article', '%s articles', $rt_found, 'ranstech-digital' ), number_format_i18n( $rt_found ) );
}
?>
<main id="top" class="rt-main rt-main--index" tabindex="-1">
	<header class="rt-page-head">
		<div class="container">
			<p class="eyebrow"><?php echo esc_html( $rt_eyebrow ); ?></p>
			<h1 class="rt-page-head__title"><?php echo esc_html( $rt_title ); ?></h1>
			<?php if ( '' !== $rt_lede ) : ?>
				<p class="rt-page-head__lede"><?php echo esc_html( $rt_lede ); ?></p>
			<?php endif; ?>
			<div class="rt-page-head__tools">
				<?php get_search_form(); ?>
				<p class="rt-page-head__count"><?php echo esc_html( $rt_count ); ?></p>
			</div>
		</div>
	</header>

	<div class="container rt-main__body">
		<?php if ( have_posts() ) : ?>
			<div class="rt-list">
				<?php
				while ( have_posts() ) :
					the_post();
					$rt_terms = get_the_category();
					?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'rt-card' ); ?>>
						<?php if ( has_post_thumbnail() ) : ?>
							<a class="rt-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
								<?php the_post_thumbnail( 'medium_large', array( 'loading' => 'lazy' ) ); ?>
							</a>
						<?php endif; ?>
						<div class="rt-card__body">
							<p class="rt-card__meta">
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
								<?php if ( $rt_terms ) : ?>
									<span aria-hidden="true">·</span>
									<?php echo esc_html( $rt_terms[0]->name ); ?>
								<?php endif; ?>
								<span aria-hidden="true">·</span>
								<?php
								/* translators: %s: reading time in minutes. */
								echo esc_html( sprintf( __( '%s min read', 'ranstech-digital' ), number_format_i18n( ranstech_reading_time() ) ) );
								?>
							</p>
							<h2 class="rt-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
							<div class="rt-card__excerpt"><?php the_excerpt(); ?></div>
							<a class="rt-card__more" href="<?php the_permalink(); ?>">
								<?php esc_html_e( 'Read the article', 'ranstech-digital' ); ?> <span aria-hidden="true">&rarr;</span>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'mid_size'  => 1,
					'prev_text' => __( '&larr; Previous', 'ranstech-digital' ),
					'next_text' => __( 'Next &rarr;', 'ranstech-digital' ),
					'class'     => 'rt-pagination',
				)
			);
			?>
		<?php else : ?>
			<div class="rt-empty">
				<h2><?php echo is_search() ? esc_html__( 'Nothing matched that search', 'ranstech-digital' ) : esc_html__( 'Nothing published here yet', 'ranstech-digital' ); ?></h2>
				<p><?php esc_html_e( 'Try a shorter phrase, a single word, or start from one of the pages below.', 'ranstech-digital' ); ?></p>
				<p class="rt-empty__links">
					<a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Services', 'ranstech-digital' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>"><?php esc_html_e( 'Case studies', 'ranstech-digital' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/tools/' ) ); ?>"><?php esc_html_e( 'Tools', 'ranstech-digital' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Get in touch', 'ranstech-digital' ); ?></a>
				</p>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
