<?php
/**
 * Inner page template with a branded title band.
 *
 * A page called "Case Study" or "Case Studies" gets the modern case studies
 * layout automatically, with no template to select — the slug is enough. This
 * runs before get_header() so the case studies template can render the whole
 * page (header included) without anything being printed twice.
 */
if ( is_page( ranstech_case_study_slugs() ) || is_page_template( 'page-case-studies.php' ) ) {
	include get_template_directory() . '/page-case-studies.php';
	return;
}

// A page called "Tools" gets the tools layout, no template selection needed.
if ( is_page( 'tools' ) || is_page_template( 'page-tools.php' ) ) {
	include get_template_directory() . '/page-tools.php';
	return;
}

get_header();

$slug  = get_post_field( 'post_name', get_queried_object_id() );
$intro = array(
	'about'           => array( 'ABOUT US', 'The people behind your websites and automations.' ),
	'case-studies'    => array( 'CASE STUDIES', 'Real problems, the systems we built, and the difference they made.' ),
	'web-development' => array( 'WHITE LABEL PARTNER', 'Build a remote white label team. You handle the clients, we handle the code.' ),
	'privacy-policy'  => array( 'LEGAL', 'How we collect, use and protect your information.' ),
);
$eyebrow  = isset( $intro[ $slug ] ) ? $intro[ $slug ][0] : 'RANSTECH DIGITAL';
$subtitle = isset( $intro[ $slug ] ) ? $intro[ $slug ][1] : '';
?>
<main id="top">
	<?php while ( have_posts() ) : the_post(); ?>
		<section class="page-hero">
			<div class="orb orb-one"></div>
			<div class="orb orb-two"></div>
			<div class="container">
				<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<h1><?php the_title(); ?></h1>
				<?php if ( $subtitle ) : ?>
					<p class="page-hero-copy"><?php echo esc_html( $subtitle ); ?></p>
				<?php endif; ?>
			</div>
		</section>
		<section class="rt-content page-body">
			<div class="container">
				<article <?php post_class(); ?>>
					<div class="entry"><?php the_content(); ?></div>
				</article>
			</div>
		</section>
	<?php endwhile; ?>
</main>
<?php get_footer();
