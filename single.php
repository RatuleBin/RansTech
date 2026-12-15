<?php
/**
 * Single post template.
 *
 * A post is the one page where the reader has chosen to read, so it gets a real
 * article layout: title, date, reading time, the featured image, the content at
 * a comfortable measure, and previous/next links at the end. Before this it was
 * a bare <h1> and an unstyled .entry block.
 *
 * @package ranstech-digital
 */

get_header(); ?>

<main id="top" class="rt-main rt-main--single" tabindex="-1">
	<div class="container">
		<?php
		while ( have_posts() ) :
			the_post();
			$rt_terms = get_the_category();
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'rt-article' ); ?>>
				<header class="rt-article__head">
					<p class="eyebrow">
						<?php
						echo $rt_terms
							? esc_html( $rt_terms[0]->name )
							: esc_html__( 'Article', 'ranstech-digital' );
						?>
					</p>
					<h1 class="rt-article__title"><?php the_title(); ?></h1>
					<p class="rt-article__meta">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
						<span class="rt-sep" aria-hidden="true"></span>
						<?php
						/* translators: %s: reading time in minutes. */
						echo esc_html( sprintf( __( '%s min read', 'ranstech-digital' ), number_format_i18n( ranstech_reading_time() ) ) );
						?>
						<span class="rt-sep" aria-hidden="true"></span>
						<?php echo esc_html( get_the_author() ); ?>
					</p>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="rt-article__media">
						<?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?>
					</figure>
				<?php endif; ?>

				<div class="entry rt-article__body"><?php the_content(); ?></div>

				<?php
				/*
				 * A post written with <!--nextpage--> only shows its first page unless
				 * wp_link_pages() prints the rest, and nothing here did.
				 */
				wp_link_pages(
					array(
						'before' => '<nav class="rt-article__pages" aria-label="' . esc_attr__( 'Article pages', 'ranstech-digital' ) . '">',
						'after'  => '</nav>',
					)
				);
				?>

				<footer class="rt-article__foot">
					<?php
					/*
					 * The label is part of the link text, so it sits inside the bordered
					 * card instead of floating above it.
					 */
					$rt_prev_label = '<span class="rt-article__nav-label">' . esc_html__( 'Previous article', 'ranstech-digital' ) . '</span>%title';
					$rt_next_label = '<span class="rt-article__nav-label">' . esc_html__( 'Next article', 'ranstech-digital' ) . '</span>%title';
					$rt_prev = get_previous_post_link( '%link', $rt_prev_label );
					$rt_next = get_next_post_link( '%link', $rt_next_label );
					?>
					<?php if ( $rt_prev || $rt_next ) : ?>
						<nav class="rt-article__nav" aria-label="<?php esc_attr_e( 'More articles', 'ranstech-digital' ); ?>">
							<?php if ( $rt_prev ) : ?>
								<div class="rt-article__nav-item rt-article__nav-item--prev"><?php echo wp_kses_post( $rt_prev ); ?></div>
							<?php endif; ?>
							<?php if ( $rt_next ) : ?>
								<div class="rt-article__nav-item rt-article__nav-item--next"><?php echo wp_kses_post( $rt_next ); ?></div>
							<?php endif; ?>
						</nav>
					<?php endif; ?>
					<p class="rt-article__back">
						<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Talk to us about a project like this', 'ranstech-digital' ); ?></a>
					</p>
				</footer>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
