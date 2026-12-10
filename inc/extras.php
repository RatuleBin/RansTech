<?php
/**
 * Extras, built into the theme (formerly the "RansTech Extras" plugin):
 * Organization + FAQPage structured data, click analytics.
 * The n8n webhook is configured in Settings -> RansTech Settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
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
	/*
	 * Google wants a logo for the Organization node; without one the rich result
	 * is dropped. The theme ships logo.png, so point at it when it is there.
	 */
	$logo = get_theme_file_path( 'assets/images/logo.png' );
	if ( file_exists( $logo ) ) {
		$organization['logo'] = array(
			'@type' => 'ImageObject',
			'url'   => get_theme_file_uri( 'assets/images/logo.png' ),
		);
		$size = @getimagesize( $logo ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		if ( $size ) {
			$organization['logo']['width']  = (int) $size[0];
			$organization['logo']['height'] = (int) $size[1];
		}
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
