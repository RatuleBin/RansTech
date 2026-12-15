<?php
/**
 * Extras, built into the theme (formerly the "RansTech Extras" plugin):
 * Organization + FAQPage structured data, click analytics.
 * The n8n webhook is configured in Settings -> RansTech Settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The theme logo as a schema.org ImageObject, or an empty array.
 *
 * @return array
 */
function ranstech_logo_schema() {
	$file = 'assets/images/logo.png';
	if ( ! file_exists( get_theme_file_path( $file ) ) ) {
		return array();
	}
	$image = array(
		'@type' => 'ImageObject',
		'url'   => get_theme_file_uri( $file ),
	);
	$size = @getimagesize( get_theme_file_path( $file ) ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
	if ( $size ) {
		$image['width']  = (int) $size[0];
		$image['height'] = (int) $size[1];
	}
	return $image;
}

/* ---------- Structured data: Organization + FAQPage on the front page ---------- */
add_action( 'wp_head', function () {
	if ( ! is_front_page() && ! is_home() ) {
		return;
	}
	$questions = array();
	foreach ( ranstech_faqs() as $faq ) {
		$questions[] = array(
			'@type'          => 'Question',
			'name'           => $faq[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $faq[1] ),
		);
	}
	$organization = array(
		'@type'  => 'Organization',
		'name'   => 'RansTech Digital',
		'url'    => home_url( '/' ),
		'email'  => get_theme_mod( 'ranstech_contact_email', 'ratul@ranstechdigital.com' ),
		'sameAs' => array( get_theme_mod( 'ranstech_linkedin_url', 'https://www.linkedin.com/in/ratulbin/' ) ),
	);
	// Google wants a logo for the Organization node; without one the rich result
	// is dropped. The theme ships logo.png, so point at it when it is there.
	$logo = ranstech_logo_schema();
	if ( $logo ) {
		$organization['logo'] = $logo;
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			$organization,
			array(
				'@type'      => 'FAQPage',
				'mainEntity' => $questions,
			),
		),
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 5 );


/* ---------- Structured data: one case study ---------- */
add_action( 'wp_head', function () {
	if ( ! is_singular( 'rgp_case_study' ) ) {
		return;
	}
	$post = get_queried_object();
	if ( ! $post instanceof WP_Post ) {
		return;
	}

	$data = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'Article',
		'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
		'description'      => wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '…' ),
		'datePublished'    => get_post_time( 'c', true, $post ),
		'dateModified'     => get_post_modified_time( 'c', true, $post ),
		'mainEntityOfPage' => get_permalink( $post ),
		'url'              => get_permalink( $post ),
		'author'           => array(
			'@type' => 'Organization',
			'name'  => 'RansTech Digital',
			'url'   => home_url( '/' ),
		),
		'publisher'        => array(
			'@type' => 'Organization',
			'name'  => 'RansTech Digital',
			'url'   => home_url( '/' ),
		),
	);

	$hero = (string) get_post_meta( $post->ID, '_rgp_hero', true );
	if ( '' !== $hero ) {
		// A path saved by an older import has to become a URL before it is schema.
		$data['image'] = function_exists( 'ranstech_case_media_url' ) ? ranstech_case_media_url( $hero ) : $hero;
	}
	$logo = ranstech_logo_schema();
	if ( $logo ) {
		$data['publisher']['logo'] = $logo;
	}

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 6 );
