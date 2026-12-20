<?php
/**
 * RansTech Digital theme functions.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function ranstech_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );
	// Strings are written with the 'ranstech-digital' domain; without this the
	// translations in languages/ would never load.
	load_theme_textdomain( 'ranstech-digital', get_template_directory() . '/languages' );
}

/**
 * A WhatsApp click-to-chat link in the only format WhatsApp accepts.
 *
 * wa.me takes digits only: no plus sign, no spaces, no leading 00. WhatsApp's
 * own help page is explicit that wa.me/+15551234567 is wrong. Stored settings
 * (and anything pasted by hand) are normalised here, so an older value saved
 * with a "+" still produces a working link.
 *
 * @param string $value A wa.me URL or a phone number.
 * @return string A safe wa.me URL with digits only, or '' if nothing usable.
 */
function ranstech_whatsapp_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}

	// Accept a full URL, a bare number, or "+880 1575 115472".
	$digits = preg_replace( '/\D/', '', preg_replace( '/^.*?wa\.me\//i', '', $value ) );

	// "00" is an international dialling prefix, never part of the number.
	if ( 0 === strpos( $digits, '00' ) ) {
		$digits = substr( $digits, 2 );
	}
	/*
	 * A leftover 0 is the domestic trunk prefix (0044 7911... -> 447911...).
	 * Stripping one is safe; stripping every zero would mangle numbers that
	 * legitimately follow the country code with 0 in some regions, so only the
	 * stray leading run that is not part of a real number is removed.
	 */
	if ( strlen( $digits ) > 11 && 0 === strpos( $digits, '0' ) ) {
		$digits = ltrim( $digits, '0' );
	}

	if ( strlen( $digits ) < 7 || strlen( $digits ) > 15 ) {
		return '';
	}

	return 'https://wa.me/' . $digits;
}

/*
 * Core separates the page title from the site name with an en dash. A plain
 * pipe keeps the browser tab and search results free of dash characters.
 */
add_filter( 'document_title_separator', function () {
	return '|';
} );

add_action( 'after_setup_theme', 'ranstech_setup' );

function ranstech_assets() {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'ranstech-fonts', 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap', array(), null );
	wp_enqueue_style( 'ranstech-main', get_theme_file_uri( 'assets/css/main.css' ), array(), $ver );
	wp_enqueue_style( 'ranstech-custom', get_theme_file_uri( 'assets/css/custom.css' ), array( 'ranstech-main' ), $ver );
	wp_enqueue_style( 'ranstech-style', get_stylesheet_uri(), array( 'ranstech-custom' ), $ver );
	wp_enqueue_script( 'ranstech-main', get_theme_file_uri( 'assets/js/main.js' ), array(), $ver, true );
}
add_action( 'wp_enqueue_scripts', 'ranstech_assets' );

/* Design layer loads last so it wins over earlier stylesheets (incl. the merged Growth Pack / Extras CSS). */
function ranstech_design_assets() {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'ranstech-design', get_theme_file_uri( 'assets/css/design.css' ), array( 'ranstech-style' ), $ver );
}
add_action( 'wp_enqueue_scripts', 'ranstech_design_assets', 30 );

/* Case studies page/cards: after the design layer so it refines rather than fights. */
function ranstech_case_study_assets() {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'ranstech-case-studies', get_theme_file_uri( 'assets/css/case-studies.css' ), array( 'ranstech-design' ), $ver );

	/*
	 * The script covers two things: the filter chips on /case-studies/, and the
	 * call replay on a single case study. Load it for both, and nowhere else.
	 */
	if ( ( function_exists( 'ranstech_is_case_studies_view' ) && ranstech_is_case_studies_view() ) || is_singular( 'rgp_case_study' ) ) {
		wp_enqueue_script(
			'ranstech-case-studies',
			get_theme_file_uri( 'assets/js/case-studies.js' ),
			array(),
			$ver,
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'ranstech_case_study_assets', 40 );

/* Tools library: same layer as the case studies sheet, loaded only where used. */
function ranstech_tool_assets() {
	if ( ! function_exists( 'ranstech_is_tools_view' ) || ! ranstech_is_tools_view() ) {
		return;
	}
	wp_enqueue_style(
		'ranstech-tools',
		get_theme_file_uri( 'assets/css/tools.css' ),
		array( 'ranstech-design' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'ranstech_tool_assets', 40 );

/*
 * Clean layer: the site's visual language, and the last stylesheet to load.
 * Every earlier sheet keeps its layout rules; this one replaces the paint
 * (colour, borders, type, spacing, shadows) so the page reads as one system.
 */
function ranstech_clean_assets() {
	wp_enqueue_style(
		'ranstech-clean',
		get_theme_file_uri( 'assets/css/clean.css' ),
		array( 'ranstech-design' ),
		wp_get_theme()->get( 'Version' )
	);
}
add_action( 'wp_enqueue_scripts', 'ranstech_clean_assets', 60 );

/* Preconnect to Google Fonts for faster first paint. */
function ranstech_resource_hints( $urls, $type ) {
	if ( 'preconnect' === $type ) {
		$urls[] = 'https://fonts.googleapis.com';
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' => 'anonymous' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'ranstech_resource_hints', 10, 2 );

/*
 * Scroll-reveal needs JavaScript, so the hidden state is opt-in: this marks the
 * document as .js-reveal only when JS is actually running. If the script is
 * blocked, fails, or is cached without this snippet, the text stays visible
 * instead of being left at opacity 0.
 */
function ranstech_head_extras() {
	echo '<noscript><style>[data-reveal]{opacity:1!important;transform:none!important}</style></noscript>' . "\n";
	echo '<script>document.documentElement.classList.add("js-reveal");</script>' . "\n";
	if ( ! has_site_icon() ) {
		printf( '<link rel="icon" href="%s" type="image/png">' . "\n", esc_url( get_theme_file_uri( 'assets/images/favicon.png' ) ) );
	}
}
add_action( 'wp_head', 'ranstech_head_extras', 5 );

/* Customizer: contact email used by the "Book a Meeting" buttons. */
function ranstech_customize( $wp_customize ) {
	$wp_customize->add_section( 'ranstech_contact', array(
		'title'    => __( 'Contact', 'ranstech-digital' ),
		'priority' => 30,
	) );
	$wp_customize->add_setting( 'ranstech_contact_email', array(
		'default'           => 'ratul@ranstechdigital.com',
		'sanitize_callback' => 'sanitize_email',
	) );
	$wp_customize->add_control( 'ranstech_contact_email', array(
		'label'   => __( 'Contact email', 'ranstech-digital' ),
		'section' => 'ranstech_contact',
		'type'    => 'email',
	) );

	$links = array(
		'ranstech_booking_url'  => array( __( 'Booking link (Calendly)', 'ranstech-digital' ), 'https://calendly.com/ranstechdigital/est' ),
		'ranstech_linkedin_url' => array( __( 'LinkedIn URL', 'ranstech-digital' ), 'https://www.linkedin.com/in/ratulbin/' ),
		'ranstech_whatsapp_url' => array( __( 'WhatsApp URL', 'ranstech-digital' ), 'https://wa.me/8801575115472' ),
	);
	$wp_customize->add_section( 'ranstech_voice', array(
		'title'       => __( 'Voice demo', 'ranstech-digital' ),
		'description' => __( 'Optional: upload a recorded demo (MP3) made with a human-sounding AI voice. A demo URL set in Settings, under RansTech Settings, takes priority. If both are empty, the demo uses the best voice your visitor\'s browser provides.', 'ranstech-digital' ),
		'priority'    => 31,
	) );
	$wp_customize->add_setting( 'ranstech_voice_audio', array(
		'default'           => 0,
		'sanitize_callback' => 'absint',
	) );
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'ranstech_voice_audio', array(
		'label'     => __( 'Demo audio (MP3)', 'ranstech-digital' ),
		'section'   => 'ranstech_voice',
		'mime_type' => 'audio',
	) ) );

	foreach ( $links as $id => $def ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $def[1],
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $def[0],
			'section' => 'ranstech_contact',
			'type'    => 'url',
		) );
	}
}
add_action( 'customize_register', 'ranstech_customize' );

function ranstech_logo_url() {
	return get_theme_file_uri( 'assets/images/logo.png' );
}

/* Section links work from the front page and from inner pages. */
function ranstech_anchor( $hash ) {
	return is_front_page() ? '#' . $hash : home_url( '/#' . $hash );
}

/**
 * Split a page's content into a hero lede and the rest.
 *
 * The block editor stores every block as an HTML comment pair, so splitting the
 * raw content on line breaks put literal "<!-- wp:paragraph -->" text on screen
 * as the hero paragraph of the Case Studies and Tools pages. The comments are
 * removed first; the first paragraph is reduced to text because it is printed
 * with esc_html(), and the remainder is returned as HTML for the page body.
 *
 * @param string $content Raw post content.
 * @return array array( string $lede, string $rest ).
 */
function ranstech_page_intro( $content ) {
	$content = preg_replace( '/<!--.*?-->/s', '', (string) $content );
	$paras   = preg_split( '/\R+/', trim( (string) $content ) );
	$paras   = array_values( array_filter( array_map( 'trim', (array) $paras ), 'strlen' ) );

	$lede = $paras ? trim( wp_strip_all_tags( array_shift( $paras ) ) ) : '';

	return array( $lede, implode( "\n\n", $paras ) );
}

/**
 * Eyebrow, title and description for the blog index, archives and search.
 *
 * The fallback templates used to start at <h2>, so a search result page, a
 * category archive and the blog index had no <h1> at all and no heading that
 * said what the reader was looking at. This gives them one, from the query.
 *
 * @return array array( string $eyebrow, string $title, string $description ).
 */
function ranstech_archive_header() {
	if ( is_search() ) {
		$query = get_search_query( false );
		return array(
			__( 'Search', 'ranstech-digital' ),
			$query
				/* translators: %s: what the visitor searched for. */
				? sprintf( __( 'Results for “%s”', 'ranstech-digital' ), $query )
				: __( 'Search the site', 'ranstech-digital' ),
			__( 'Articles, notes and walkthroughs from the work we do.', 'ranstech-digital' ),
		);
	}
	if ( is_category() || is_tag() || is_tax() ) {
		return array(
			is_tag() ? __( 'Tag', 'ranstech-digital' ) : __( 'Topic', 'ranstech-digital' ),
			single_term_title( '', false ),
			trim( wp_strip_all_tags( term_description() ) ),
		);
	}
	if ( is_author() ) {
		/*
		 * get_the_author() reads the global $authordata, which is only set once
		 * the loop starts; on an author archive the queried object already has
		 * what is needed.
		 */
		$rt_author = get_queried_object();
		return array(
			__( 'Author', 'ranstech-digital' ),
			$rt_author instanceof WP_User ? $rt_author->display_name : __( 'Author', 'ranstech-digital' ),
			$rt_author instanceof WP_User ? trim( (string) $rt_author->description ) : '',
		);
	}
	if ( is_date() ) {
		/*
		 * get_the_archive_title() returns "Year: 2026" / "Month: December 2026".
		 * Built from the query instead, so the heading is just the date and does
		 * not repeat a label that is already in the eyebrow.
		 */
		$rt_title = wp_strip_all_tags( get_the_archive_title() );
		if ( is_year() ) {
			$rt_title = (string) get_query_var( 'year' );
		} elseif ( is_month() ) {
			$rt_title = date_i18n( 'F Y', mktime( 0, 0, 0, (int) get_query_var( 'monthnum' ), 1, (int) get_query_var( 'year' ) ) );
		} elseif ( is_day() ) {
			$rt_title = date_i18n( 'j F Y', mktime( 0, 0, 0, (int) get_query_var( 'monthnum' ), (int) get_query_var( 'day' ), (int) get_query_var( 'year' ) ) );
		}
		return array(
			__( 'Archive', 'ranstech-digital' ),
			$rt_title,
			'',
		);
	}
	if ( is_post_type_archive() ) {
		return array(
			__( 'Archive', 'ranstech-digital' ),
			wp_strip_all_tags( post_type_archive_title( '', false ) ),
			'',
		);
	}
	return array(
		__( 'Journal', 'ranstech-digital' ),
		__( 'Notes from the work', 'ranstech-digital' ),
		__( 'What we built, what broke, and what we would do differently next time.', 'ranstech-digital' ),
	);
}

/**
 * Estimated reading time for a post, in whole minutes.
 *
 * @param int|WP_Post|null $post Post to measure. Defaults to the current one.
 * @return int Minutes, minimum 1.
 */
function ranstech_reading_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 1;
	}
	$text  = wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) );
	$words = str_word_count( $text );
	return max( 1, (int) ceil( $words / 200 ) );
}

/* Booking link: Calendly by default, editable in the Customizer. */
function ranstech_booking_url() {
	return get_theme_mod( 'ranstech_booking_url', 'https://calendly.com/ranstechdigital/est' );
}

/*
 * Recorded voice demo (optional). This is the single source of truth for the demo
 * audio: the homepage player and the [rgp_voice_demo] shortcode both read it.
 * The Settings -> RansTech Settings URL wins, then the Customizer media file, so a
 * demo entered in either place is used everywhere.
 */
function ranstech_voice_audio_url() {
	// 1. Audio URL set in Settings -> RansTech Settings.
	$url = function_exists( 'rgp_opt' ) ? rgp_opt( 'voice_audio' ) : '';
	// 2. Media file picked in Appearance -> Customize -> Voice demo.
	if ( ! $url ) {
		$id = absint( get_theme_mod( 'ranstech_voice_audio', 0 ) );
		if ( $id ) {
			$url = (string) wp_get_attachment_url( $id );
		}
	}
	return $url ? (string) $url : '';
}

/* Adds page-slug-{slug} to the body class so inner pages can be styled individually. */
function ranstech_body_class( $classes ) {
	if ( is_page() ) {
		$classes[] = 'page-slug-' . sanitize_html_class( get_post_field( 'post_name', get_queried_object_id() ) );
	}
	return $classes;
}
add_filter( 'body_class', 'ranstech_body_class' );

/* ------------------------------------------------------------------
 * Merged from the former "RansTech Site Updates" plugin
 * ---------------------------------------------------------------- */

/* White Label page now lives on a subdomain. */
function ranstech_whitelabel_url() {
	return apply_filters( 'ranstech_whitelabel_url', 'https://web.ranstechdigital.com/' );
}

/* The Our Work page was removed: send old links to the homepage (301). */
function ranstech_our_work_redirect() {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH ), '/' );
	foreach ( array( 'our-work' ) as $gone ) {
		if ( $gone !== $path && 0 !== strpos( $path, $gone . '/' ) ) {
			continue;
		}
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'ranstech_our_work_redirect', 1 );

/* Old /web-development/ URL -> subdomain (301). */
function ranstech_whitelabel_redirect() {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? $_SERVER['REQUEST_URI'] : '', PHP_URL_PATH ), '/' );
	if ( 'web-development' === $path || 0 === strpos( $path, 'web-development/' ) ) {
		wp_redirect( ranstech_whitelabel_url(), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'ranstech_whitelabel_redirect', 1 );

/*
 * The homepage text is edited directly in front-page.php. This filter applies
 * the same updates to text saved inside pages and posts (About, Privacy...).
 */
function ranstech_content_updates( $html ) {
	// "Nearly 50+" contradicted the "50+ AI agents" proof figures shown elsewhere.
	$html = preg_replace( '/Nearly\s+200\s+websites\s+delivered/i', '50+ AI agents delivered', $html );
	$html = preg_replace_callback(
		'/\$\s?1,000\s*(?:–|&ndash;|&#8211;|&#x2013;|-)\s*\$\s?2,000/u',
		function () {
			return '$600 to $1,800';
		},
		$html
	);
	$html = preg_replace_callback(
		'/href=(["\'])(?:https?:\/\/(?:www\.)?ranstechdigital\.com)?\/web-development\/?\1/i',
		function ( $m ) {
			return 'href=' . $m[1] . ranstech_whitelabel_url() . $m[1];
		},
		$html
	);
	return $html;
}
add_filter( 'the_content', 'ranstech_content_updates', 20 );

/*
 * Voice demo script. Each line: speaker (ai|caller), text, delivery.
 * Delivery shapes how the line is spoken (pace, pitch, pause afterwards):
 * warm, empathy, guide, confirm for Ava; worried, relieved, plain for the caller.
 *
 * Each line also carries a recorded clip name. The clips in assets/audio/ are a
 * real studio-quality voice, not the robotic device voice: browser speech
 * synthesis was the reason the demo sounded synthetic on most machines.
 */
function ranstech_voice_script() {
	return array(
		array( 'ai', 'Thank you for calling RansTech Plumbing, this is Ava. How can I help you today?', 'warm', 'ava-01' ),
		array( 'caller', 'Hi, my kitchen sink is leaking and there’s water under the cabinet.', 'worried', 'caller-01' ),
		array( 'ai', 'Oh no, I’m sorry about that. Let’s get it under control. Is the water still running, or has it slowed down?', 'empathy', 'ava-02' ),
		array( 'caller', 'It’s a slow drip, but it’s getting worse.', 'worried', 'caller-02' ),
		array( 'ai', 'Okay. If you can, turn the small valve under the sink clockwise to shut the water off. That protects your cabinet while we get someone to you.', 'guide', 'ava-03' ),
		array( 'caller', 'Done. That stopped it.', 'relieved', 'caller-03' ),
		array( 'ai', 'Perfect, well done. I’ve marked this as urgent. May I have your name, and the service address?', 'warm', 'ava-04' ),
		array( 'caller', 'It’s Mark. Forty two Maple Street.', 'plain', 'caller-04' ),
		array( 'ai', 'Thank you, Mark. A technician is free this afternoon, between two and four. I’ve booked that for you, and you’ll get a text confirmation shortly. Is there anything else I can help with?', 'confirm', 'ava-05' ),
	);
}

/**
 * Is the recorded demo available?
 *
 * Checked on disk so the page never points at a clip that was not deployed: the
 * player falls back to the transcript-only mode instead of going silent.
 *
 * @param string $clip Clip base name, e.g. "ava-03".
 * @return string URL, or '' when the file is missing.
 */
function ranstech_voice_clip_url( $clip ) {
	if ( ! $clip ) {
		return '';
	}
	// Check the same path the URL is built from, so a child theme's override is
	// what gets tested (and what gets played).
	$rel = 'assets/audio/' . $clip . '.mp3';
	if ( ! file_exists( get_theme_file_path( $rel ) ) ) {
		return '';
	}
	return get_theme_file_uri( $rel );
}

/**
 * Every recorded clip as a URL list, in script order.
 *
 * @return array List of array( speaker, clip url, pause ms ).
 */
function ranstech_voice_demo_clips() {
	$out = array();
	foreach ( ranstech_voice_script() as $line ) {
		$clip = isset( $line[3] ) ? $line[3] : '';
		$url  = ranstech_voice_clip_url( $clip );
		if ( ! $url ) {
			return array(); // Incomplete set: use the single recorded demo or the transcript.
		}
		$tone   = ranstech_voice_tones( $line[0], isset( $line[2] ) ? $line[2] : '' );
		$out[]  = array( $line[0], $url, (int) $tone[2] );
	}
	return $out;
}

/* [rate, pitch, pause in ms after the line] for a speaker + delivery. */
function ranstech_voice_tones( $who, $delivery ) {
	$map = array(
		'warm'    => array( 0.94, 1.08, 420 ),
		'empathy' => array( 0.88, 1.02, 560 ),
		'guide'   => array( 0.90, 1.05, 520 ),
		'confirm' => array( 0.95, 1.10, 400 ),
		'worried' => array( 1.04, 0.96, 300 ),
		'relieved' => array( 0.98, 0.98, 320 ),
		'plain'   => array( 1.00, 0.95, 280 ),
	);
	if ( isset( $map[ $delivery ] ) ) {
		return $map[ $delivery ];
	}
	return 'ai' === $who ? $map['warm'] : $map['plain'];
}

/* FAQ list: used by the homepage and by the FAQ structured data. */
function ranstech_faqs() {
	return array(
		array( 'Is plumbing your only service?', 'No. Our main service is AI automation: n8n workflows, AI agents, CRM automation and voice agents. Plumbing AI receptionists are one specialized offering.' ),
		array( 'How does the AI receptionist handle bookings?', 'It captures booking requests using your available schedule. Confirmation, urgent-call handoffs and escalation rules are agreed during setup.' ),
		array( 'Can the voice agent sound like our business?', 'Yes. We shape the greeting, tone, questions and escalation rules around your brand and the way your team already works.' ),
		array( 'Does the listed pricing apply to every project?', 'No. The setup and maintenance ranges apply to the plumbing AI receptionist. Other automation projects are quoted separately. Telephony and AI usage are billed separately.' ),
	);
}

/* ------------------------------------------------------------------
 * Merged plugin features (Growth Pack + Extras + form handling)
 *
 * If one of the old plugins is still active, skip loading the merged code
 * so nothing is declared twice. Deactivate the plugins to switch it on.
 * ---------------------------------------------------------------- */
function ranstech_legacy_plugins_active() {
	return defined( 'RGP_VER' ) || defined( 'RTSU_VERSION' ) || function_exists( 'rx_lead_handle' );
}

if ( ranstech_legacy_plugins_active() ) {
	add_action( 'admin_notices', function () {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p><strong>RansTech Digital theme:</strong> the Growth Pack, Extras and Site Updates features are now built into the theme. Deactivate the plugins "RansTech Site Updates", "RansTech Growth Pack" and "RansTech Extras" (Plugins screen) to use the theme\'s own version. Your saved settings and leads are kept.</p></div>';
	} );
} else {
	require_once get_template_directory() . '/inc/growth-pack.php';
	require_once get_template_directory() . '/inc/extras.php';
}

/* Case studies: shared data/rendering plus the /case-studies/ route. */
require_once get_template_directory() . '/inc/case-studies.php';
require_once get_template_directory() . '/inc/case-plumbing.php';
require_once get_template_directory() . '/inc/case-study-route.php';
require_once get_template_directory() . '/inc/tools.php';
require_once get_template_directory() . '/inc/youtube-seo.php';
require_once get_template_directory() . '/inc/sitemap.php';
