<?php
/**
 * Case studies: data source and rendering.
 *
 * Case studies are "Case Studies" entries in wp-admin (post type rgp_case_study,
 * edited under Testimonials / Case Studies). There is no built-in demo set: if no
 * real project exists, the page shows its empty state and a link to book a call.
 *
 * Everything here is shared by page-case-studies.php and the [rgp_case_studies]
 * shortcode, so there is one description of a case study rather than two.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Service categories used for the filter chips on the case studies page.
 *
 * @return array slug => label
 */
function ranstech_case_study_cats() {
	return array(
		'voice' => 'AI Voice Agent',
		'n8n'   => 'n8n Automation',
		'crm'   => 'CRM Automation',
		'web'   => 'Web & White Label',
	);
}

/**
 * Work out which service category a case study belongs to.
 *
 * Uses the explicit category when present, then falls back to the words in the
 * tools/title/sector, so real wp-admin entries get a chip without extra fields.
 *
 * @param array $cs Case study.
 * @return string Category slug, or '' when nothing matches.
 */
/**
 * Is this entry actually written, or just a title waiting for content?
 *
 * @param array $cs Case study row.
 * @return bool
 */
function ranstech_case_study_is_written( $cs ) {
	$body   = isset( $cs['body'] ) && is_array( $cs['body'] ) ? trim( implode( ' ', $cs['body'] ) ) : '';
	$detail = trim( (string) ( $cs['client'] ?? '' ) . (string) ( $cs['result'] ?? '' ) . (string) ( $cs['before'] ?? '' ) . (string) ( $cs['after'] ?? '' ) );
	return '' !== $body && '' !== $detail;
}

function ranstech_case_study_category( $cs ) {
	$cats = ranstech_case_study_cats();
	if ( ! empty( $cs['category'] ) && isset( $cats[ $cs['category'] ] ) ) {
		return $cs['category'];
	}

	$haystack = strtolower( trim(
		( isset( $cs['tools'] ) ? $cs['tools'] : '' ) . ' ' .
		( isset( $cs['title'] ) ? $cs['title'] : '' ) . ' ' .
		( isset( $cs['sector'] ) ? $cs['sector'] : '' )
	) );

	// Order matters: the most specific tool wins, and loose words are avoided so
	// "Website enquiries" is not filed under web builds.
	$order = array(
		'n8n'   => array( 'n8n', 'zapier', 'make.com', 'workflow' ),
		'voice' => array( 'voice', 'receptionist', 'phone agent', 'retell', 'vapi', 'twilio' ),
		'crm'   => array( 'crm', 'pipeline', 'hubspot', 'spreadsheet', 'gohighlevel' ),
		'web'   => array( 'wordpress', 'white-label', 'white label', 'website build', 'woocommerce' ),
	);
	foreach ( $order as $slug => $needles ) {
		foreach ( $needles as $needle ) {
			if ( false !== strpos( $haystack, $needle ) ) {
				return $slug;
			}
		}
	}
	return '';
}

/**
 * Return the case studies to display.
 *
 * Only real entries are returned: these come from published "Case Studies" posts
 * in wp-admin. There is no built-in fallback set, so the page shows its empty
 * state until a real project is added.
 *
 * @param array $args {
 *     @type int $limit Maximum number to return. Default 12.
 * }
 * @return array List of normalised case studies.
 */
function ranstech_case_studies( $args = array() ) {
	$args = wp_parse_args( $args, array( 'limit' => 12 ) );
	$out  = array();

	if ( post_type_exists( 'rgp_case_study' ) ) {
		$posts = get_posts( array(
			'post_type'              => 'rgp_case_study',
			'post_status'            => 'publish',
			'numberposts'            => (int) $args['limit'],
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		) );
		foreach ( $posts as $post ) {
			// Keep paragraph breaks: a single block would drop the author's structure.
			$body = preg_split( '/\R\s*\R/', trim( wp_strip_all_tags( $post->post_content ) ) );
			$body = array_values( array_filter( array_map( 'trim', (array) $body ), 'strlen' ) );
			$out[] = array(
				'title'    => get_the_title( $post ),
				'client'   => (string) get_post_meta( $post->ID, '_rgp_client', true ),
				'sector'   => '',
				'category' => '',
				'before'   => (string) get_post_meta( $post->ID, '_rgp_before', true ),
				'after'    => (string) get_post_meta( $post->ID, '_rgp_after', true ),
				'result'   => (string) get_post_meta( $post->ID, '_rgp_result', true ),
				'tools'    => (string) get_post_meta( $post->ID, '_rgp_tools', true ),
				// Metrics are optional on real entries; keep the panel consistent without them.
				'metrics'  => array(),
				'timeline' => '',
				'process'  => array(),
				'outcome'  => array(),
				'body'     => $body,
				// Only a real project written in wp-admin can claim verification.
				'verified' => '1' !== get_post_meta( $post->ID, '_rgp_demo', true ),
			);
		}
	}

	// Resolve a category for every entry once, so the renderer stays simple.
	foreach ( $out as $i => $cs ) {
		$out[ $i ]['category'] = ranstech_case_study_category( $cs );
	}

	/*
	 * A draft left lying around in wp-admin must never reach a client page.
	 * The Growth Pack writes a fill-in draft titled "Case study draft (fill in
	 * a real project)", and it only takes one mis-click to publish it. An entry
	 * counts as written once there is a real body and a real client or outcome;
	 * a title on its own is not a case study.
	 */
	$out = array_values( array_filter( $out, 'ranstech_case_study_is_written' ) );

	return $out;
}

/**
 * Which categories are actually used, in the canonical order.
 *
 * @param array $studies Case studies.
 * @return array slug => label
 */
function ranstech_case_study_cats_used( $studies ) {
	$used = array();
	foreach ( $studies as $cs ) {
		if ( ! empty( $cs['category'] ) ) {
			$used[ $cs['category'] ] = true;
		}
	}
	$out = array();
	foreach ( ranstech_case_study_cats() as $slug => $label ) {
		if ( isset( $used[ $slug ] ) ) {
			$out[ $slug ] = $label;
		}
	}
	return $out;
}

/**
 * Render one case study as a card.
 *
 * @param array $cs       Case study as returned by ranstech_case_studies().
 * @param int   $index    1-based position, shown as the card number.
 * @param bool  $featured Render the larger, two-column layout.
 * @return string HTML.
 */
function ranstech_render_case_study( $cs, $index = 1, $featured = false ) {
	$cs = wp_parse_args( $cs, array(
		'title' => '', 'client' => '', 'sector' => '', 'before' => '',
		'after' => '', 'result' => '', 'tools' => '', 'metrics' => array(),
		'timeline' => '', 'process' => array(), 'outcome' => array(), 'verified' => false,
		'body' => array(), 'category' => '',
	) );

	$cats   = ranstech_case_study_cats();
	$cat    = $cs['category'];
	$anchor = sanitize_title( $cs['title'] );
	$class  = 'cs-card';
	if ( $featured ) {
		$class .= ' cs-card--featured';
	}

	$html  = '<article class="' . esc_attr( $class ) . '" id="' . esc_attr( $anchor ) . '"'
		. ' data-cat="' . esc_attr( $cat ) . '" data-reveal>';
	$html .= '<div class="cs-card__grid"><div class="cs-card__main">';

	$html .= '<header class="cs-card__head">';
	$html .= '<div class="cs-card__meta">';
	$html .= '<span class="cs-card__num" aria-hidden="true">' . esc_html( str_pad( (string) $index, 2, '0', STR_PAD_LEFT ) ) . '</span>';
	if ( $cat && isset( $cats[ $cat ] ) ) {
		$html .= '<span class="cs-card__cat">' . esc_html( $cats[ $cat ] ) . '</span>';
	}
	// Only genuinely published, non-demo entries reach this point.
	if ( ! empty( $cs['verified'] ) ) {
		$html .= '<span class="cs-badge cs-badge--verified">Client project</span>';
	}
	$html .= '</div>';

	if ( $cs['title'] ) {
		$html .= '<h2 class="cs-card__title">' . esc_html( $cs['title'] ) . '</h2>';
	}

	$byline = array_filter( array( $cs['client'], $cs['sector'] ) );
	if ( $byline ) {
		$html .= '<p class="cs-card__client">' . esc_html( implode( ' · ', $byline ) ) . '</p>';
	}

	// A read time makes the card feel like a real write-up, not a marketing tile.
	$read_text = wp_strip_all_tags( implode( ' ', (array) $cs['body'] ) . ' ' . $cs['before'] . ' ' . $cs['after'] );
	$read_text = preg_replace( '/[\x{2018}\x{2019}]/u', "'", $read_text );
	$words     = str_word_count( (string) $read_text, 0, "'" );
	$facts = array();
	if ( $words > 40 ) {
		$facts[] = max( 1, (int) ceil( $words / 200 ) ) . ' min read';
	}
	if ( $cs['timeline'] ) {
		$facts[] = 'Delivered in ' . $cs['timeline'];
	}
	if ( $facts ) {
		$html .= '<p class="cs-card__time">' . esc_html( implode( ' · ', $facts ) ) . '</p>';
	}
	$html .= '</header>';

	if ( ! empty( $cs['body'] ) && is_array( $cs['body'] ) ) {
		$html .= '<div class="cs-body">';
		foreach ( $cs['body'] as $paragraph ) {
			if ( '' === trim( (string) $paragraph ) ) {
				continue;
			}
			$html .= '<p>' . esc_html( $paragraph ) . '</p>';
		}
		$html .= '</div>';
	}

	$html .= '</div><aside class="cs-card__side">';

	if ( ! empty( $cs['metrics'] ) && is_array( $cs['metrics'] ) ) {
		$html .= '<ul class="cs-metrics">';
		foreach ( $cs['metrics'] as $metric ) {
			$value = isset( $metric[0] ) ? $metric[0] : '';
			$label = isset( $metric[1] ) ? $metric[1] : '';
			if ( '' === $value && '' === $label ) {
				continue;
			}
			$html .= '<li><strong>' . esc_html( $value ) . '</strong><span>' . esc_html( $label ) . '</span></li>';
		}
		$html .= '</ul>';
	}

	if ( $cs['before'] || $cs['after'] ) {
		$html .= '<div class="cs-ba">';
		if ( $cs['before'] ) {
			$html .= '<div class="cs-ba__col cs-ba__before"><h3>Before</h3><p>' . esc_html( $cs['before'] ) . '</p></div>';
		}
		if ( $cs['after'] ) {
			$html .= '<div class="cs-ba__col cs-ba__after"><h3>After</h3><p>' . esc_html( $cs['after'] ) . '</p></div>';
		}
		$html .= '</div>';
	}

	if ( $cs['result'] ) {
		$html .= '<p class="cs-result"><span>Result</span>' . esc_html( $cs['result'] ) . '</p>';
	}

	$html .= '</aside></div>';

	if ( ! empty( $cs['process'] ) && is_array( $cs['process'] ) ) {
		$html .= '<div class="cs-process">';
		$html .= '<p class="cs-process__label">How it was delivered</p>';
		$html .= '<ol class="cs-process__list">';
		foreach ( $cs['process'] as $step ) {
			$when = isset( $step[0] ) ? $step[0] : '';
			$what = isset( $step[1] ) ? $step[1] : '';
			$why  = isset( $step[2] ) ? $step[2] : '';
			$html .= '<li><span class="cs-process__when">' . esc_html( $when ) . '</span>'
				. '<strong>' . esc_html( $what ) . '</strong>'
				. ( $why ? '<p>' . esc_html( $why ) . '</p>' : '' ) . '</li>';
		}
		$html .= '</ol></div>';
	}

	if ( $cs['tools'] ) {
		$html .= '<footer class="cs-card__foot"><span class="cs-tools__label">Tools</span><span class="cs-tools__list">';
		foreach ( array_filter( array_map( 'trim', explode( ',', $cs['tools'] ) ) ) as $tool ) {
			$html .= '<span class="cs-chip">' . esc_html( $tool ) . '</span>';
		}
		$html .= '</span></footer>';
	}

	$html .= '</article>';

	return $html;
}
