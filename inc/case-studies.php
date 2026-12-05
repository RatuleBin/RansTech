<?php
/**
 * Case studies: data source and rendering.
 *
 * Real case studies are "Case Studies" entries in wp-admin (post type
 * rgp_case_study, edited under Testimonials / Case Studies). When none exist yet,
 * the page falls back to the demo set below so it is never empty during a build.
 *
 * Everything here is shared by page-case-studies.php and the demo-content
 * installer, so there is one description of a case study rather than two.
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
 * Demo case studies, written around RansTech Digital's actual offers:
 * AI voice receptionists for plumbing, n8n lead intake, CRM automation and
 * white-label web development.
 *
 * These are EXAMPLES. Replace them with real projects (and real numbers) before
 * launch: add a Case Study in wp-admin and it takes priority automatically.
 *
 * Keys map onto the post meta saved by the Case Study editor:
 * client, before, after, result, tools.
 */
function ranstech_case_studies_demo() {
	return array(
		array(
			'title'    => 'Every after-hours call answered for a plumbing company',
			'client'   => 'Brooks & Sons Plumbing',
			'timeline' => '6 weeks',
			'process'  => array(
				array( 'Week 1', 'Mapped the calls', 'Listened to three weeks of voicemail and call logs, and wrote down the questions a dispatcher actually asks before booking.' ),
				array( 'Week 2-3', 'Built and scripted Ava', 'Built the voice agent, the urgent/standard rules and the SMS handoff to the on-call technician.' ),
				array( 'Week 4', 'Ran it in parallel', 'Ava answered after hours while the office listened to every recording. Eleven scripts were rewritten from what callers actually said.' ),
				array( 'Week 5-6', 'Went live', 'Switched over after hours, then added lunchtime cover. Weekly call reviews for the first month.' ),
			),
			'sector'   => 'Plumbing · 6 vans · United States',
			'category' => 'voice',
			'before'   => 'Calls after 5pm went to voicemail. The office called people back the next morning, by which time most had rung another plumber.',
			'after'    => 'Ava answers on the first ring, takes the address and the problem, flags burst pipes as urgent and books the visit straight into the schedule.',
			'result'   => '38% more after-hours jobs booked',
			'tools'    => 'AI voice agent, n8n, Twilio, HubSpot',
			'metrics'  => array(
				array( '24/7', 'call coverage' ),
				array( '38%', 'more after-hours jobs' ),
			),
			'body'     => array(
				'The owner was doing quotes all day and could not answer the phone while under a sink. Voicemail was losing work quietly: callers rarely leave a message for a plumber they have never used.',
				'We set up an AI receptionist that answers in the company\'s name, asks the questions a dispatcher would ask, and routes anything urgent to the on-call technician by SMS. n8n writes the job to the CRM and texts the customer a confirmation, so nobody re-types an address.',
			),
		),
		array(
			'title'    => 'Website enquiries answered in under a minute',
			'client'   => 'ClearFlow Home Services',
			'timeline' => '3 weeks',
			'process'  => array(
				array( 'Week 1', 'Audited the inbox', 'Timed every first reply for two weeks to find the real delay, not the assumed one.' ),
				array( 'Week 2', 'Built the workflow', 'n8n watch on the form, an AI first reply, two qualifying questions and a lead score.' ),
				array( 'Week 3', 'Routed and tuned', 'Slack routing by service area, then rewrote the reply copy from real customer responses.' ),
			),
			'sector'   => 'Home services · Canada',
			'category' => 'n8n',
			'before'   => 'Form enquiries sat in a shared inbox. First reply averaged 4 hours 20 minutes, and hot leads had often booked elsewhere before anyone opened the email.',
			'after'    => 'An n8n workflow replies instantly, asks two qualifying questions, scores the lead and notifies the right person in Slack. Nothing sits in an inbox overnight.',
			'result'   => 'First reply in under 60 seconds',
			'tools'    => 'n8n, AI agent, Gmail, Slack, HubSpot',
			'metrics'  => array(
				array( '< 1 min', 'first response' ),
				array( '0', 'leads left overnight' ),
			),
			'body'     => array(
				'Speed is the whole game in home services. The team was not slow because they did not care; the enquiry simply landed in the same inbox as invoices and supplier mail.',
				'The workflow now watches the form, sends a helpful reply within seconds and qualifies the job before a human sees it. The owner gets a short Slack message with the address, the service and how urgent it is.',
			),
		),
		array(
			'title'    => 'One CRM pipeline instead of three spreadsheets',
			'client'   => 'Webb Heating & Air',
			'timeline' => '4 weeks',
			'process'  => array(
				array( 'Week 1', 'Mapped the real process', 'Shadowed the office for two days. The written process and the actual process were different.' ),
				array( 'Week 2-3', 'Built one pipeline', 'Imported three spreadsheets, deduplicated, and rebuilt the stages around how jobs actually move.' ),
				array( 'Week 4', 'Added the safety net', 'Follow-up reminders for anything untouched in three days, plus a weekly pipeline review.' ),
			),
			'sector'   => 'HVAC · United States',
			'category' => 'crm',
			'before'   => 'Leads lived in three spreadsheets and a notebook. Follow-ups depended on whoever remembered, and there was no single view of what was in the pipeline.',
			'after'    => 'Every enquiry lands in one CRM pipeline with the source, the service and the next step. Automatic follow-up reminders replace memory.',
			'result'   => '200+ hours of admin saved a year',
			'tools'    => 'n8n, CRM automation, Google Sheets',
			'metrics'  => array(
				array( '200+ hrs', 'admin saved / year' ),
				array( '1', 'pipeline, not 3' ),
			),
			'body'     => array(
				'The business had grown past the point where spreadsheets could keep up, but nobody had time to migrate everything by hand.',
				'We mapped the real process first, then built the automation around it: one pipeline, automatic record creation, and reminders for anything that has not moved in three days. The team kept their existing tools; the copy-paste went away.',
			),
		),
		array(
			'title'    => 'A white-label web team for an agency',
			'client'   => 'Whitlock Drainage (agency partner)',
			'timeline' => '6 weeks',
			'process'  => array(
				array( 'Week 1', 'Agreed the handover', 'Fixed the deliverable checklist and the review points, so nothing depended on memory.' ),
				array( 'Week 2-5', 'Built in batches', 'Three sites per sprint, staging review before every go-live.' ),
				array( 'Week 6', 'Handover', 'Launch checklist and a short walkthrough video for each account manager.' ),
			),
			'sector'   => 'White-label web development · United Kingdom',
			'category' => 'web',
			'before'   => 'The agency was turning down web work because their designer was already at capacity, and subcontractors kept missing handover dates.',
			'after'    => 'A remote build team handled design and WordPress delivery under the agency\'s own brand, with a fixed handover checklist and staging review before every go-live.',
			'result'   => '12 client sites delivered in 6 weeks',
			'tools'    => 'WordPress, white-label process, staging',
			'metrics'  => array(
				array( '12', 'sites in 6 weeks' ),
				array( '100%', 'on-time handover' ),
			),
			'body'     => array(
				'White-label work only succeeds when the end client never notices a second team. That means the agency keeps the relationship and the branding; the build happens quietly behind it.',
				'We run a fixed handover: staging link for review, a launch checklist, and a short Loom walkthrough for the account manager so they can answer questions without asking us.',
			),
		),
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
 * Return case studies for display: real wp-admin entries first, otherwise demo.
 *
 * @param array $args {
 *     @type bool $real_only  Only wp-admin entries (no demo fallback).
 *     @type int  $limit      Maximum number to return. Default 12.
 * }
 * @return array List of normalised case studies.
 */
function ranstech_case_studies( $args = array() ) {
	$args = wp_parse_args( $args, array( 'real_only' => false, 'limit' => 12 ) );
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
				'demo'     => '1' === get_post_meta( $post->ID, '_rgp_demo', true ),
			);
		}
	}

	if ( ! $out && ! $args['real_only'] ) {
		foreach ( array_slice( ranstech_case_studies_demo(), 0, (int) $args['limit'] ) as $demo ) {
			$demo['demo'] = true;
			$out[]        = $demo;
		}
	}

	// Resolve a category for every entry once, so the renderer stays simple.
	foreach ( $out as $i => $cs ) {
		$out[ $i ]['category'] = ranstech_case_study_category( $cs );
	}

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
		'timeline' => '', 'process' => array(), 'outcome' => array(),
		'body' => array(), 'demo' => false, 'category' => '',
	) );

	$cats   = ranstech_case_study_cats();
	$cat    = $cs['category'];
	$anchor = sanitize_title( $cs['title'] );
	$class  = 'cs-card';
	if ( $featured ) {
		$class .= ' cs-card--featured';
	}
	if ( $cs['demo'] ) {
		$class .= ' cs-card--demo';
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
