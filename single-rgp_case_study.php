<?php
/**
 * One case study, served at /case-study/{slug}/ (see inc/case-study-route.php).
 *
 * The list at /case-studies/ is deliberately short: a card carries the opening
 * line and the result, and sends the reader here for the whole story — the
 * write-up, the call replay, the price table and what it changed. That keeps
 * the list scannable and gives every study a URL worth sharing.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$cs        = function_exists( 'ranstech_case_study_entry' ) ? ranstech_case_study_entry( get_post() ) : array();
	$cs        = ranstech_case_study_defaults( $cs );
	$cats      = ranstech_case_study_cats();
	$cat_label = ( '' !== $cs['category'] && isset( $cats[ $cs['category'] ] ) ) ? $cats[ $cs['category'] ] : '';
	$archive   = home_url( '/case-studies/' );
	$article   = ranstech_render_case_study_article( $cs );

	$facts = array();
	if ( ! empty( $cs['read_time'] ) ) {
		$facts[] = array( (string) $cs['read_time'], 'min read' );
	}
	if ( '' !== $cs['date'] ) {
		$facts[] = array( $cs['date'], 'published' );
	}
	if ( ! empty( $cs['tools_list'] ) ) {
		$facts[] = array( (string) count( $cs['tools_list'] ), count( $cs['tools_list'] ) > 1 ? 'tools' : 'tool' );
	}
	?>
	<main id="top" class="cs-page cs-single" tabindex="-1">
		<article <?php post_class( 'cs-single__article' ); ?>>
			<header class="cs-single__hero">
				<div class="cs-single__orb cs-single__orb--one" aria-hidden="true"></div>
				<div class="cs-single__orb cs-single__orb--two" aria-hidden="true"></div>
				<div class="container">
					<nav class="cs-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ranstech-digital' ); ?>">
						<a href="<?php echo esc_url( $archive ); ?>"><?php esc_html_e( 'Case studies', 'ranstech-digital' ); ?></a>
						<span class="cs-crumbs__sep" aria-hidden="true">/</span>
						<span aria-current="page"><?php echo esc_html( $cat_label ? $cat_label : get_the_title() ); ?></span>
					</nav>

					<?php
					/*
					 * The category sits in the breadcrumb, so it is not printed twice.
					 * Without one, the eyebrow carries the accent instead.
					 */
					if ( '' === $cat_label ) :
						?>
						<p class="eyebrow"><?php esc_html_e( 'Case study', 'ranstech-digital' ); ?></p>
					<?php endif; ?>
					<h1 class="cs-single__title"><?php the_title(); ?></h1>

					<p class="cs-single__meta">
						<?php echo ranstech_case_study_badge( $cs ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?>
						<?php if ( '' !== $cs['client'] ) : ?>
							<span class="cs-single__client"><?php echo esc_html( $cs['client'] ); ?></span>
						<?php endif; ?>
					</p>

					<?php if ( $facts ) : ?>
						<ul class="cs-single__facts">
							<?php foreach ( $facts as $fact ) : ?>
								<li><strong><?php echo esc_html( $fact[0] ); ?></strong><span><?php echo esc_html( $fact[1] ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</header>

			<section class="cs-single__main">
				<div class="container cs-single__grid">
					<div class="cs-single__body">
						<?php
						if ( '' !== $article ) {
							echo $article; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
						} else {
							// An entry with a title and nothing else still shows its content.
							echo '<div class="rt-content"><div class="entry">';
							the_content();
							echo '</div></div>';
						}
						?>
					</div>

					<aside class="cs-single__side">
						<?php
						$glance = array();
						if ( '' !== $cs['client'] ) {
							$glance[] = array( __( 'Client', 'ranstech-digital' ), $cs['client'] );
						}
						if ( '' !== $cat_label ) {
							$glance[] = array( __( 'Service', 'ranstech-digital' ), $cat_label );
						}
						if ( '' !== $cs['timeline'] ) {
							$glance[] = array( __( 'Delivered in', 'ranstech-digital' ), $cs['timeline'] );
						}
						if ( '' !== $cs['date'] ) {
							$glance[] = array( __( 'Published', 'ranstech-digital' ), $cs['date'] );
						}
						if ( $glance ) :
							?>
							<div class="cs-single__panel" data-reveal>
								<p class="cs-single__panel-label"><?php esc_html_e( 'At a glance', 'ranstech-digital' ); ?></p>
								<dl class="cs-single__list">
									<?php foreach ( $glance as $row ) : ?>
										<div>
											<dt><?php echo esc_html( $row[0] ); ?></dt>
											<dd><?php echo esc_html( $row[1] ); ?></dd>
										</div>
									<?php endforeach; ?>
								</dl>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $cs['tools_list'] ) ) : ?>
							<div class="cs-single__panel" data-reveal>
								<p class="cs-single__panel-label"><?php esc_html_e( 'Tools used', 'ranstech-digital' ); ?></p>
								<p class="cs-tools__list">
									<?php foreach ( $cs['tools_list'] as $tool ) : ?>
										<span class="cs-chip"><?php echo esc_html( $tool ); ?></span>
									<?php endforeach; ?>
								</p>
							</div>
						<?php endif; ?>

						<div class="cs-single__cta" data-reveal>
							<p class="cs-single__panel-label"><?php esc_html_e( 'Your turn', 'ranstech-digital' ); ?></p>
							<p class="cs-single__cta-copy"><?php esc_html_e( 'Tell us what is slowing your team down and we will show you what we would automate first.', 'ranstech-digital' ); ?></p>
							<a class="button" href="<?php echo esc_url( ranstech_booking_url() ); ?>"><?php esc_html_e( 'Book a Meeting', 'ranstech-digital' ); ?></a>
							<a class="cs-single__back" href="<?php echo esc_url( $archive ); ?>">&larr; <?php esc_html_e( 'All case studies', 'ranstech-digital' ); ?></a>
						</div>
					</aside>
				</div>
			</section>
		</article>

		<?php
		/*
		 * More work, so a reader who finishes one story has somewhere to go.
		 * Off on a site with a single case study: one card is not "more".
		 */
		$related = array();
		foreach ( ranstech_case_studies( array( 'limit' => 4 ) ) as $other ) {
			if ( (int) $other['id'] !== (int) get_the_ID() ) {
				$related[] = $other;
			}
			if ( count( $related ) >= 3 ) {
				break;
			}
		}
		?>
		<?php if ( $related ) : ?>
			<section class="cs-related">
				<div class="container">
					<div class="cs-related__head">
						<p class="eyebrow"><?php esc_html_e( 'More work', 'ranstech-digital' ); ?></p>
						<h2><?php esc_html_e( 'Another problem we removed', 'ranstech-digital' ); ?></h2>
					</div>
					<div class="cs-list cs-list--related">
						<?php
						$i = 0;
						foreach ( $related as $other ) {
							$i++;
							echo ranstech_render_case_study( $other, $i, false ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
						}
						?>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php get_template_part( 'template-parts/cta-band' ); ?>
	</main>
	<?php
endwhile;

get_footer();
