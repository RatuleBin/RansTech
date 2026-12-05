<?php
/**
 * Template Name: Case Studies
 *
 * Case studies page, used at /case-studies/ (routed by inc/case-study-route.php)
 * and for any page where this template is picked in Page Attributes.
 *
 * It lists the "Case Studies" entries. Until some exist it shows the demo set
 * from inc/case-studies.php so the page is never empty during a build.
 *
 * When a real page exists, its title becomes the H1, its first paragraph fills
 * the hero and the rest of the content is shown under the cards — so the page can
 * be edited in wp-admin without touching theme code.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$studies = ranstech_case_studies( array( 'limit' => 12 ) );
$page    = ranstech_case_studies_page();

$eyebrow  = __( 'Case Studies', 'ranstech-digital' );
$headline = __( 'Work that removed the busywork', 'ranstech-digital' );
$lede     = __( 'Real problems, the systems we built, and the difference they made. Each one started with a single repetitive task that was quietly costing time.', 'ranstech-digital' );
$footnote = '';

if ( $page && $page->post_content ) {
	// The page's own words win, so the copy can be changed in wp-admin.
	// Split on any line break, not only blank lines: a single line break is still
	// a paragraph in the block editor, and blank-line splitting was swallowing
	// headings and short lines (they ended up glued into the paragraph before them).
	$paras = preg_split( '/\R+/', trim( $page->post_content ) );
	$paras = array_values( array_filter( array_map( 'trim', (array) $paras ), 'strlen' ) );

	if ( $page->post_title ) {
		$headline = get_the_title( $page );
	}
	if ( $paras ) {
		$lede = array_shift( $paras );
	}
	if ( $paras ) {
		$footnote = implode( "\n\n", $paras );
	}
}

$cats_used = ranstech_case_study_cats_used( $studies );
$any_demo  = false;
foreach ( $studies as $cs ) {
	if ( ! empty( $cs['demo'] ) ) {
		$any_demo = true;
		break;
	}
}

$count = count( $studies );
?>
<main id="top" class="cs-page">
	<section class="cs-hero">
		<div class="cs-hero__orb cs-hero__orb--one" aria-hidden="true"></div>
		<div class="cs-hero__orb cs-hero__orb--two" aria-hidden="true"></div>
		<div class="container">
			<div class="cs-hero__grid">
				<div class="cs-hero__text">
					<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
					<h1 class="cs-hero__title"><?php echo esc_html( $headline ); ?></h1>
					<p class="cs-hero__lede"><?php echo esc_html( $lede ); ?></p>
					<p class="cs-hero__actions">
						<a class="button" href="<?php echo esc_url( ranstech_booking_url() ); ?>">Book a Meeting</a>
						<a class="cs-hero__link" href="#case-studies">Read the case studies &darr;</a>
					</p>
				</div>
				<?php
				/*
				 * The hero numbers come from the studies below, not from invented
				 * figures: a client reading a case study page checks whether the
				 * headline matches the detail. If there are no studies yet, only the
				 * count is shown.
				 */
				$hero_facts = array();
				if ( $count ) {
					$hero_facts[] = array( (string) $count, 'documented builds' );
				}
				$cats_n = count( ranstech_case_study_cats_used( $studies ) );
				if ( $cats_n > 1 ) {
					$hero_facts[] = array( (string) $cats_n, 'service areas' );
				}
				?>
				<?php if ( $hero_facts ) : ?>
					<div class="cs-hero__stats">
						<?php foreach ( $hero_facts as $fact ) : ?>
							<div class="cs-hero__stat">
								<strong><?php echo esc_html( $fact[0] ); ?></strong>
								<span><?php echo esc_html( $fact[1] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="cs-body-section" id="case-studies">
		<div class="container">
			<?php if ( $any_demo ) : ?>
				<p class="cs-note" data-reveal><strong>How to read this page.</strong> These are capability studies: the kinds of engagement we build and how we deliver them, described without client names or measured results. Each one is replaced by a client-verified case study as projects complete.</p>
			<?php endif; ?>

			<?php if ( ! $studies ) : ?>
				<div class="cs-empty" data-reveal>
					<h2>Case studies are on the way</h2>
					<p>We are documenting the first projects in detail. In the meantime, tell us what is slowing your team down and we will show you what we would automate first.</p>
					<a class="button" href="<?php echo esc_url( ranstech_booking_url() ); ?>">Book a Meeting</a>
				</div>
			<?php else : ?>
				<?php if ( count( $cats_used ) > 1 ) : ?>
					<div class="cs-filter" role="group" aria-label="<?php esc_attr_e( 'Filter case studies', 'ranstech-digital' ); ?>">
						<button type="button" class="cs-filter__btn is-active" data-cs-filter="all" aria-pressed="true"><?php esc_html_e( 'All work', 'ranstech-digital' ); ?></button>
						<?php foreach ( $cats_used as $slug => $label ) : ?>
							<button type="button" class="cs-filter__btn" data-cs-filter="<?php echo esc_attr( $slug ); ?>" aria-pressed="false"><?php echo esc_html( $label ); ?></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="cs-list" data-cs-list>
					<?php
					$i = 0;
					foreach ( $studies as $cs ) :
						$i++;
						// The first study gets the wide layout when there is more than one.
						echo ranstech_render_case_study( $cs, $i, ( 1 === $i && count( $studies ) > 1 ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside the renderer.
					endforeach;
					?>
				</div>

				<p class="cs-none">No case studies in this category yet.</p>

				<div class="cs-top-wrap">
					<a class="cs-top" href="#top">&uarr; Back to top</a>
				</div>
			<?php endif; ?>

			<?php if ( $footnote ) : ?>
				<div class="cs-intro entry" data-reveal><?php echo wp_kses_post( wpautop( $footnote ) ); ?></div>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-band' ); ?>
</main>
<?php get_footer(); ?>
