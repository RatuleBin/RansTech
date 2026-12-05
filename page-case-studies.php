<?php
/**
 * Case studies page — served automatically at /case-studies/ .
 *
 * The page is rendered from theme code, so it exists as soon as the theme is
 * active and needs no page created in wp-admin. It lists the "Case Studies"
 * entries; until some exist it shows the demo set from inc/case-studies.php.
 *
 * This template also loads for the "case-studies" page slug, but
 * ranstech_case_studies_route() is what guarantees the URL exists.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$studies = ranstech_case_studies( array( 'limit' => 12 ) );
$page    = get_page_by_path( 'case-studies' );
$intro   = $page && $page->post_content ? apply_filters( 'the_content', $page->post_content ) : '';
$any_demo = false;
foreach ( $studies as $cs ) {
	if ( ! empty( $cs['demo'] ) ) {
		$any_demo = true;
		break;
	}
}
?>
<main id="top">
	<section class="page-hero">
		<div class="orb orb-one" aria-hidden="true"></div>
		<div class="orb orb-two" aria-hidden="true"></div>
		<div class="container">
			<p class="eyebrow">CASE STUDIES</p>
			<h1>Work that removed the busywork</h1>
			<p class="page-hero-copy">Real problems, the systems we built, and the difference they made. Each one started with a single repetitive task that was quietly costing time.</p>
		</div>
	</section>

	<section class="section cs-page">
		<div class="container">
			<?php if ( $intro ) : ?>
				<div class="cs-intro entry" data-reveal><?php echo wp_kses_post( $intro ); ?></div>
			<?php endif; ?>

			<?php if ( ! $studies ) : ?>
				<div class="cs-empty" data-reveal>
					<h2>Case studies are on the way</h2>
					<p>We are documenting the first projects in detail. In the meantime, tell us what is slowing your team down and we will show you what we would automate first.</p>
					<a class="button" href="<?php echo esc_url( ranstech_booking_url() ); ?>">Book a Meeting</a>
				</div>
			<?php else : ?>
				<?php if ( $any_demo ) : ?>
					<p class="cs-note" data-reveal><strong>Demo content.</strong> These examples are illustrative placeholders, not client results. Add a real Case Study in wp-admin and it appears here automatically; delete the demo set from Settings &rarr; RansTech Settings.</p>
				<?php endif; ?>

				<div class="cs-list" data-reveal>
					<?php foreach ( $studies as $cs ) : ?>
						<?php echo ranstech_render_case_study( $cs ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside the renderer. ?>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-band' ); ?>
</main>
<?php get_footer(); ?>
