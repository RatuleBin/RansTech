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
 * Capability studies.
 *
 * These describe the ENGAGEMENTS RansTech actually builds — the problem shape,
 * the approach, and how it is delivered — rather than inventing results for
 * clients who never existed. That is a deliberate content decision:
 *
 *  - No client names. Naming a business that did not hire us (or one that did,
 *    without permission) is a real risk, so engagements are described by shape:
 *    "a six-van plumbing company", not a made-up company name.
 *  - No invented figures. "Calls no longer reach voicemail" describes the change
 *    in kind; "38% more jobs" would be a measured claim that cannot be backed.
 *  - "verified" is false for every entry here. It is set true per study once a
 *    real, completed project with the client's agreement replaces it, which is
 *    what the badge on the card keys off.
 *
 * To publish a genuine result, add a Case Study in wp-admin: real entries take
 * precedence over this set automatically.
 *
 * Keys map onto the post meta saved by the Case Study editor:
 * client, before, after, result, tools.
 */
function ranstech_case_studies_demo() {
	return array(
		array(
			'title'    => 'After-hours calls answered instead of sent to voicemail',
			'client'   => 'A plumbing company with six vans',
			'timeline' => '6 weeks',
			'process'  => array(
				array( 'Week 1', 'Mapped the calls', 'Reviewed voicemail and call logs to see which calls were being lost, and wrote down the questions a dispatcher actually asks before booking.' ),
				array( 'Week 2-3', 'Built the agent', 'Built the voice agent, the urgent and standard booking rules, and the SMS handoff to the on-call technician.' ),
				array( 'Week 4', 'Ran it in parallel', 'The agent answered after hours while the office listened to every recording, and the script was rewritten around what callers actually said.' ),
				array( 'Week 5-6', 'Switched over', 'After-hours cover went live first, then lunchtime cover. Call recordings are reviewed weekly for the first month.' ),
			),
			'sector'   => 'Plumbing · after-hours cover',
			'category' => 'voice',
			'before'   => 'Calls outside office hours rang out or reached voicemail. The office called people back the next morning, by which time many had already rung another plumber.',
			'after'    => 'The agent answers on the first ring, takes the address and the problem, flags burst pipes and leaks as urgent, and books the visit into the schedule.',
			'result'   => 'After-hours calls are answered and booked instead of reaching voicemail',
			'tools'    => 'AI voice agent, n8n, Twilio, HubSpot',
			'metrics'  => array(
				array( '24/7', 'call answering' ),
				array( '0', 'calls left in voicemail' ),
			),
			'body'     => array(
				'Small trade businesses lose work quietly. Nobody complains about a plumber who does not pick up — they simply call the next one, and the owner never learns a job existed.',
				'This is the shape of engagement that fixes it: an agent that answers in the company name, asks the questions a dispatcher would ask, and routes anything urgent to the on-call technician by SMS. n8n writes the job to the CRM and texts the customer a confirmation, so nobody re-types an address.',
			),
		),
		array(
			'title'    => 'Website enquiries answered while they are still enquiries',
			'client'   => 'A home services company',
			'timeline' => '3 weeks',
			'process'  => array(
				array( 'Week 1', 'Audited the inbox', 'Timed the first reply to every enquiry to find where the delay actually came from.' ),
				array( 'Week 2', 'Built the workflow', 'n8n watches the form, sends an AI first reply, asks two qualifying questions and scores the lead.' ),
				array( 'Week 3', 'Routed and tuned', 'Routed by service area to Slack, then rewrote the reply copy from real customer responses.' ),
			),
			'sector'   => 'Home services · lead intake',
			'category' => 'n8n',
			'before'   => 'Form enquiries landed in a shared inbox alongside invoices and supplier mail. The first reply depended on somebody noticing the email.',
			'after'    => 'A workflow replies within seconds, asks two qualifying questions, scores the lead and notifies the right person in Slack.',
			'result'   => 'Enquiries get an immediate reply instead of waiting in a shared inbox',
			'tools'    => 'n8n, AI agent, Gmail, Slack, HubSpot',
			'metrics'  => array(
				array( 'Minutes', 'not hours, to first reply' ),
				array( '0', 'enquiries left unseen overnight' ),
			),
			'body'     => array(
				'Speed is the whole game in home services. Teams are rarely slow because they do not care; the enquiry lands in the same inbox as everything else and waits its turn.',
				'The workflow watches the form, replies within seconds and qualifies the job before a human sees it. The owner gets a short Slack message with the address, the service and how urgent it is, and can answer from the van.',
			),
		),
		array(
			'title'    => 'Leads in one pipeline instead of three spreadsheets',
			'client'   => 'An HVAC company',
			'timeline' => '4 weeks',
			'process'  => array(
				array( 'Week 1', 'Mapped the process', 'Shadowed the office to find the real workflow, which did not match the written one.' ),
				array( 'Week 2-3', 'Built one pipeline', 'Imported the spreadsheets, removed duplicates and rebuilt the stages around how jobs actually move.' ),
				array( 'Week 4', 'Added the safety net', 'Follow-up reminders for anything untouched for three days, plus a weekly pipeline review.' ),
			),
			'sector'   => 'HVAC · sales pipeline',
			'category' => 'crm',
			'before'   => 'Leads lived in spreadsheets and a notebook. Follow-ups depended on whoever remembered, and there was no single view of what was in the pipeline.',
			'after'    => 'Every enquiry lands in one CRM pipeline with the source, the service and the next step. Follow-up reminders replace memory.',
			'result'   => 'One pipeline with automatic follow-ups instead of three spreadsheets',
			'tools'    => 'n8n, CRM automation, Google Sheets',
			'metrics'  => array(
				array( '1', 'pipeline, not three' ),
				array( '3 days', 'before a stale lead is flagged' ),
			),
			'body'     => array(
				'Businesses outgrow spreadsheets before anyone has time to replace them. The cost is invisible: leads that were never followed up on, and no way to see how much work is actually in the pipeline.',
				'The realistic fix is to map the real process first, then automate around it. One pipeline, automatic record creation, and reminders for anything that has not moved. The team keeps the tools it already knows; the copy-paste goes away.',
			),
		),
		array(
			'title'    => 'Web builds delivered under an agency\'s own brand',
			'client'   => 'A digital agency, white-label',
			'timeline' => '6 weeks',
			'process'  => array(
				array( 'Week 1', 'Agreed the handover', 'Fixed the deliverable checklist and the review points so nothing depended on memory.' ),
				array( 'Week 2-5', 'Built in batches', 'Three sites per sprint, with a staging link for review before every go-live.' ),
				array( 'Week 6', 'Handover', 'Launch checklist and a short walkthrough video so the account manager can answer questions without asking us.' ),
			),
			'sector'   => 'White-label web development',
			'category' => 'web',
			'before'   => 'The agency was turning down web work because its designer was at capacity, and subcontractors kept missing handover dates.',
			'after'    => 'Design and WordPress delivery happen under the agency\'s own brand, with a fixed handover checklist and a staging review before every go-live.',
			'result'   => 'Web work delivered under the client\'s brand, on a fixed handover process',
			'tools'    => 'WordPress, white-label process, staging',
			'metrics'  => array(
				array( '3 sites', 'per two-week sprint' ),
				array( 'Fixed', 'handover checklist' ),
			),
			'body'     => array(
				'White-label work only succeeds when the end client never notices a second team. The agency keeps the relationship and the branding; the build happens quietly behind it.',
				'That needs a process, not just capacity: a staging link for review, a launch checklist, and a short walkthrough so the account manager can answer questions without going back to the developer.',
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
				// Only a real project written in wp-admin can claim verification.
				'verified' => '1' !== get_post_meta( $post->ID, '_rgp_demo', true ),
			);
		}
	}

	if ( ! $out && ! $args['real_only'] ) {
		foreach ( array_slice( ranstech_case_studies_demo(), 0, (int) $args['limit'] ) as $demo ) {
			$demo['demo']     = true;
			$demo['verified'] = false; // Capability studies are not client-verified results.
			$out[]            = $demo;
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
		'timeline' => '', 'process' => array(), 'outcome' => array(), 'verified' => false,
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
	// The claim on the card must match what can be backed up.
	$html .= ! empty( $cs['verified'] )
		? '<span class="cs-badge cs-badge--verified">Client project</span>'
		: '<span class="cs-badge cs-badge--capability">Capability study</span>';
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
