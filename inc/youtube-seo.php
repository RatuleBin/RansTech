<?php
/**
 * YouTube SEO — the /youtube-seo/ sub-service page.
 *
 * A sub-service page in the same family as "White Label Web Development": one
 * service, its own URL, its own title/description and its own proof. It sits
 * under the main services rather than replacing them, and it links back to the
 * homepage for everything else.
 *
 * The page is served by the theme, so /youtube-seo/ works as soon as the theme
 * is active and there is no page to create. If a published page called
 * "YouTube SEO" does exist, that page's title and first paragraph become the
 * hero copy — the layout stays the theme's (see page-youtube-seo.php).
 *
 * The portfolio is a PDF in Google Drive. Its URL lives in
 * ranstech_youtube_seo_portfolio_url() and can be changed with a filter, so the
 * link never has to be hunted for in the template.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Route: /youtube-seo/
 * ---------------------------------------------------------------------- */

/**
 * The slug the page lives at.
 *
 * @return string
 */
function ranstech_youtube_seo_slug() {
	return 'youtube-seo';
}

/**
 * The page's URL, for links in the header, footer and elsewhere.
 *
 * @return string
 */
function ranstech_youtube_seo_url() {
	return apply_filters( 'ranstech_youtube_seo_url', home_url( '/' . ranstech_youtube_seo_slug() . '/' ) );
}

/**
 * Is there a published page at /youtube-seo/ ?
 *
 * Published only: get_page_by_path() ignores post status, and a draft page
 * would otherwise take the route's place while WordPress served nothing.
 *
 * @return WP_Post|null
 */
function ranstech_youtube_seo_page() {
	$page = get_page_by_path( ranstech_youtube_seo_slug(), OBJECT, 'page' );
	return ( $page && 'publish' === $page->post_status ) ? $page : null;
}

/**
 * Is this request for the YouTube SEO page?
 *
 * @return bool
 */
function ranstech_is_youtube_seo_request() {
	if ( is_admin() || is_feed() || is_robots() || is_trackback() ) {
		return false;
	}
	if ( ! function_exists( 'ranstech_current_path_slug' ) ) {
		return false;
	}
	return ranstech_youtube_seo_slug() === ranstech_current_path_slug();
}

/**
 * Is the YouTube SEO layout being shown?
 *
 * Covers the routed URL, a page assigned this template, and a page whose slug is
 * "youtube-seo", so the asset loader and the SEO tags agree with the template.
 *
 * @return bool
 */
function ranstech_is_youtube_seo_view() {
	if ( ranstech_is_youtube_seo_request() ) {
		return true;
	}
	if ( is_page_template( 'page-youtube-seo.php' ) ) {
		return true;
	}
	return is_page( ranstech_youtube_seo_slug() );
}

add_action( 'init', function () {
	add_rewrite_rule( '^' . ranstech_youtube_seo_slug() . '/?$', 'index.php?rt_youtube_seo=1', 'top' );
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'rt_youtube_seo';
	return $vars;
} );

/*
 * A published page wins over the route: the rewrite rule is added "top", so it
 * matches before the page's own rule. Re-pointing the query at the page keeps its
 * title, content and admin bar, exactly like the tools and case studies routes.
 */
add_filter( 'request', function ( $query_vars ) {
	if ( empty( $query_vars['rt_youtube_seo'] ) ) {
		return $query_vars;
	}
	$page = ranstech_youtube_seo_page();
	if ( ! $page ) {
		return $query_vars;
	}
	return array( 'page_id' => (int) $page->ID );
} );

add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'rt_youtube_seo' ) && ! ranstech_is_youtube_seo_request() ) {
		return;
	}
	if ( ranstech_youtube_seo_page() ) {
		return;
	}

	status_header( 200 );
	if ( isset( $GLOBALS['wp_query'] ) ) {
		$GLOBALS['wp_query']->is_404  = false;
		$GLOBALS['wp_query']->is_home = false;
	}

	include get_template_directory() . '/page-youtube-seo.php';
	exit;
}, 7 );

/* -------------------------------------------------------------------------
 * Content used by the template and its structured data
 * ---------------------------------------------------------------------- */

/**
 * The portfolio PDF.
 *
 * Read from Google Drive, shared as "anyone with the link". Filter
 * `ranstech_youtube_seo_portfolio_url` to point at a re-uploaded file or a
 * locally hosted copy without touching the template.
 *
 * @return string
 */
function ranstech_youtube_seo_portfolio_url() {
	return (string) apply_filters(
		'ranstech_youtube_seo_portfolio_url',
		'https://drive.google.com/file/d/1jneVrsCsEVFNV0UUs5Oab9r_h1S1gQK4/view'
	);
}

/**
 * The same file, embedded. Google Drive's /preview endpoint frames cleanly and
 * keeps the page from downloading 7 MB of PDF for visitors who never open it.
 *
 * @return string
 */
function ranstech_youtube_seo_portfolio_embed() {
	$url = ranstech_youtube_seo_portfolio_url();
	if ( ! preg_match( '#/file/d/([a-zA-Z0-9_-]+)#', $url, $m ) ) {
		return '';
	}
	return 'https://drive.google.com/file/d/' . $m[1] . '/preview';
}

/**
 * What the portfolio shows, in the order the PDF presents it.
 *
 * Each entry is what the file documents — not a claim invented for the page. No
 * numbers are printed here that the portfolio does not show itself.
 *
 * @return array List of array( title, what it shows ).
 */
function ranstech_youtube_seo_portfolio_items() {
	return array(
		array(
			'SEO score up to 90+',
			'Videos scored against the same SEO checklist we audit with; the channel in the portfolio reaches 90+.',
		),
		array(
			'SEO-friendly tags',
			'Researched per video and per topic, instead of one block of tags pasted onto every upload.',
		),
		array(
			'Before &amp; after subscriber growth',
			'The same channel either side of the work, with the subscriber and view numbers as YouTube Studio reported them.',
		),
		array(
			'YouTube channel monetization',
			'Watch hours, policy flags and reused content cleaned up before the application, then the application itself.',
		),
		array(
			'YouTube Ads campaigns',
			'Paid reach used to seed a video that already holds attention — never to hide one that does not.',
		),
		array(
			'Video promotion',
			'Social media video promotion and cut-downs that put the same video in front of a second audience.',
		),
	);
}

/**
 * Frequently asked questions, printed on the page and used for FAQPage schema.
 *
 * @return array List of array( question, answer ).
 */
function ranstech_youtube_seo_faqs() {
	return array(
		array(
			'What is YouTube SEO?',
			'Everything that decides whether YouTube understands, ranks and recommends a video: the title, the tags, the description, chapters, the thumbnail, and whether viewers keep watching after they click. We work on the parts YouTube reads and the parts viewers react to.',
		),
		array(
			'Do you guarantee rankings, views or subscribers?',
			'No, and no one honest can. YouTube decides what it recommends and changes the system constantly. What we can promise is the work: researched keywords, honest packaging, a technically clean channel, and a monthly report of what changed and what it did.',
		),
		array(
			'How long before I see a change?',
			'Packaging changes usually show up in impressions and click-through within two to four weeks. Subscriber and watch-time growth is slower and depends on how often you publish and how strong the videos already are. The audit tells you which of the two you are dealing with.',
		),
		array(
			'Do you need my channel login?',
			'Not for the audit — public data and screenshots are enough. For the work itself we ask for channel-manager access, which you can revoke at any time. We never ask for your password.',
		),
		array(
			'Can you help a channel get monetized?',
			'Yes, where the channel qualifies: we check watch hours and policy risk, fix what would get an application rejected, and explain the parts that are outside anyone\'s control. We do not buy subscribers, views or watch time — that is what gets channels terminated.',
		),
		array(
			'Do you run YouTube Ads as well?',
			'Yes. Ads are a separate campaign with their own budget: we set the targeting with you, and we only put money behind videos that already keep people watching.',
		),
	);
}

/* -------------------------------------------------------------------------
 * SEO: title, description and structured data for the routed page
 * ---------------------------------------------------------------------- */

/*
 * The growth pack adds title/description/Open Graph tags for theme routes and
 * knows about /tools/ and /case-studies/. This page is a route too, so it
 * registers here rather than duplicating the meta tags.
 */
add_filter( 'ranstech_seo_route_meta', function ( $meta ) {
	/*
	 * The routed page only. Once a published page exists, WordPress serves that
	 * page and its own title/description/permalink are the correct ones.
	 */
	if ( ! ranstech_is_youtube_seo_view() || is_singular() ) {
		return $meta;
	}
	return array(
		'title' => __( 'YouTube SEO Services', 'ranstech-digital' ),
		'desc'  => __( 'YouTube SEO that gets a channel found: researched titles, tags and descriptions, packaging that earns the click, promotion, YouTube Ads and monetization support. See the portfolio.', 'ranstech-digital' ),
		'url'   => ranstech_youtube_seo_url(),
	);
} );

/**
 * Service + FAQ + breadcrumb schema for the page.
 *
 * Kept out of the theme's other schema blocks: an Organization is not a service,
 * and this is the only page that should claim to offer YouTube SEO.
 */
add_action( 'wp_head', function () {
	if ( ! ranstech_is_youtube_seo_view() ) {
		return;
	}

	$url   = ranstech_youtube_seo_url();

	/*
	 * Core only prints rel=canonical for singular content, so the routed page
	 * needs its own. Skipped when a real page is serving the route: core already
	 * printed one for that page.
	 */
	if ( ! is_singular() ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '" />' . "\n";
	}

	$faqs  = array();
	foreach ( ranstech_youtube_seo_faqs() as $faq ) {
		$faqs[] = array(
			'@type'          => 'Question',
			'name'           => $faq[0],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $faq[1] ),
		);
	}

	$provider = array(
		'@type' => 'Organization',
		'name'  => 'RansTech Digital',
		'url'   => home_url( '/' ),
	);
	$logo = function_exists( 'ranstech_logo_schema' ) ? ranstech_logo_schema() : array();
	if ( $logo ) {
		$provider['logo'] = $logo;
	}

	$data = array(
		'@context' => 'https://schema.org',
		'@graph'   => array(
			array(
				'@type'       => 'Service',
				'name'        => 'YouTube SEO',
				'serviceType' => 'YouTube SEO and channel growth',
				'url'         => $url,
				'description' => 'YouTube SEO: channel and video audits, keyword research, titles, tags and descriptions, thumbnail and packaging review, video promotion, YouTube Ads and monetization support.',
				'provider'    => $provider,
				'areaServed'  => 'Worldwide',
				'audience'    => array(
					'@type' => 'BusinessAudience',
					'name'  => 'YouTube channels, creators and brands',
				),
			),
			array(
				'@type'      => 'FAQPage',
				'mainEntity' => $faqs,
			),
			array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array(
						'@type'    => 'ListItem',
						'position' => 1,
						'name'     => 'Home',
						'item'     => home_url( '/' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 2,
						'name'     => 'Services',
						'item'     => home_url( '/#services' ),
					),
					array(
						'@type'    => 'ListItem',
						'position' => 3,
						'name'     => 'YouTube SEO',
						'item'     => $url,
					),
				),
			),
		),
	);

	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}, 7 );

/* The page's own stylesheet, loaded only here. */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! ranstech_is_youtube_seo_view() ) {
		return;
	}
	wp_enqueue_style(
		'ranstech-youtube-seo',
		get_theme_file_uri( 'assets/css/youtube-seo.css' ),
		array( 'ranstech-design' ),
		wp_get_theme()->get( 'Version' )
	);
}, 42 );
