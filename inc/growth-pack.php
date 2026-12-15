<?php
/**
 * Growth Pack features, built into the theme (formerly the "RansTech Growth Pack" plugin).
 * Contact form + leads, lead magnet, floating buttons, testimonials, case studies,
 * stat counters, voice demo shortcode, savings calculator, announcement bar,
 * back-to-top, SEO basics, analytics + cookie notice, demo content.
 *
 * Option name (rgp_opts), post types (rgp_lead, rgp_testimonial, rgp_case_study),
 * meta keys and shortcodes are unchanged, so existing data keeps working.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }


function rgp_defaults() {
	return array(
		'email'        => 'ratul@ranstechdigital.com',
		'whatsapp'     => '8801575115472',
		'wa_message'   => 'Hi RansTech Digital, I would like to talk about automation.',
		'demo_phone'   => '',
		'voice_audio'  => '',
		'magnet_file'  => '',
		'accent'       => '#6c5ce7',
		'ga_id'        => '',
		'announce_on'  => '',
		'announce_txt' => '',
		'announce_url' => '',
		'home_title'   => 'AI Automation Agency | n8n, AI Agents, CRM & Voice Agents',
		'home_desc'    => 'RansTech Digital builds n8n workflows, AI agents, CRM automation and AI voice receptionists for plumbing companies and growing businesses.',
		'og_image'     => '',
		'github_token' => '',
		// Matches the proof numbers on the page (50+ AI agents, since 2020). The old
		// default still advertised "200+ websites", a claim this theme replaced
		// everywhere else when it moved from web builds to AI automation.
		'stats'        => "50+|AI agents delivered\n2020|Building since\n24/7|AI voice coverage",
		'show_wa'      => '1',
		'show_top'     => '1',
	);
}
function rgp_opt( $key ) {
	$o = wp_parse_args( get_option( 'rgp_opts', array() ), rgp_defaults() );
	return isset( $o[ $key ] ) ? $o[ $key ] : '';
}

/* ---------- Post types ---------- */
add_action( 'init', function () {
	register_post_type( 'rgp_lead', array(
		'labels' => array( 'name' => 'Leads', 'singular_name' => 'Lead' ),
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-email-alt',
		'supports' => array( 'title' ), 'capability_type' => 'post',
		'capabilities' => array( 'create_posts' => 'do_not_allow' ), 'map_meta_cap' => true,
	) );
	register_post_type( 'rgp_testimonial', array(
		'labels' => array( 'name' => 'Testimonials', 'singular_name' => 'Testimonial', 'add_new_item' => 'Add testimonial' ),
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-format-quote',
		'supports' => array( 'title', 'editor', 'thumbnail' ),
	) );
	register_post_type( 'rgp_case_study', array(
		'labels' => array( 'name' => 'Case Studies', 'singular_name' => 'Case Study', 'add_new_item' => 'Add case study' ),
		'public' => false, 'show_ui' => true, 'menu_icon' => 'dashicons-chart-line',
		'supports' => array( 'title', 'editor', 'thumbnail' ),
	) );
} );

/* ---------- Meta boxes ---------- */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'rgp_lead_d', 'Lead details', function ( $p ) {
		foreach ( array( 'type', 'name', 'email', 'phone', 'service', 'message' ) as $k ) {
			printf( '<p><strong>%s:</strong> %s</p>', esc_html( ucfirst( $k ) ), nl2br( esc_html( get_post_meta( $p->ID, '_rgp_' . $k, true ) ) ) );
		}
	}, 'rgp_lead' );
	add_meta_box( 'rgp_t_d', 'Reviewer details', function ( $p ) {
		wp_nonce_field( 'rgp_meta', 'rgp_meta_n' );
		printf( '<p><label>Role / company<br><input type="text" class="widefat" name="rgp_role" value="%s"></label></p>', esc_attr( get_post_meta( $p->ID, '_rgp_role', true ) ) );
		printf( '<p><label>Rating (1-5)<br><input type="number" min="1" max="5" name="rgp_rating" value="%s"></label></p>', esc_attr( get_post_meta( $p->ID, '_rgp_rating', true ) ?: 5 ) );
		printf( '<p><label>Short takeaway (shown as a tag, e.g. Paid for itself in month one)<br><input type="text" class="widefat" maxlength="45" name="rgp_takeaway" value="%s"></label></p>', esc_attr( get_post_meta( $p->ID, '_rgp_takeaway', true ) ) );
		printf( '<p><label>Optional highlight ("The moment it clicked" note)<br><textarea class="widefat" rows="2" name="rgp_moment">%s</textarea></label></p>', esc_textarea( get_post_meta( $p->ID, '_rgp_moment', true ) ) );
		echo '<p>Title = reviewer name, editor = review text, featured image = photo or review screenshot.</p>';
	}, 'rgp_testimonial' );
	add_meta_box( 'rgp_c_d', 'Before / after', function ( $p ) {
		wp_nonce_field( 'rgp_meta', 'rgp_meta_n' );
		foreach ( array( 'client' => 'Client / industry', 'before' => 'Before', 'after' => 'After', 'result' => 'Headline result (e.g. 60% fewer missed calls)', 'tools' => 'Tools used (e.g. n8n, Retell, HubSpot)' ) as $k => $l ) {
			printf( '<p><label>%s<br><textarea class="widefat" rows="2" name="rgp_%s">%s</textarea></label></p>', esc_html( $l ), esc_attr( $k ), esc_textarea( get_post_meta( $p->ID, '_rgp_' . $k, true ) ) );
		}
		echo '<p><strong>Note:</strong> leave Before / After / Result empty if you would rather write these into the editor above as headings and paragraphs. Fields left empty are not printed twice.</p>';

		printf(
			'<p><label><strong>Hero image URL</strong><br><input type="url" class="widefat" name="rgp_hero" value="%s" placeholder="Leave empty to use the Featured Image"></label></p>',
			esc_attr( get_post_meta( $p->ID, '_rgp_hero', true ) )
		);
		printf(
			'<p><label><input type="checkbox" name="rgp_callflow" value="1" %s> <strong>Show the animated call replay</strong></label><br>'
			. '<span class="description">Plays the recorded Ava clips line by line inside this case study. Uses the voice demo clips in assets/audio.</span></p>',
			checked( get_post_meta( $p->ID, '_rgp_callflow', true ), '1', false )
		);
		printf(
			'<p><label><input type="checkbox" name="rgp_walkthrough" value="1" %s> <strong>This describes the service, not a delivered client job</strong></label><br>'
			. '<span class="description">Labels the card "Service walkthrough" instead of "Client project". Keep it ticked until a real client agrees to be named.</span></p>',
			checked( get_post_meta( $p->ID, '_rgp_walkthrough', true ), '1', false )
		);
		printf(
			'<p><label><strong>Price table (optional)</strong><br><textarea class="widefat" rows="3" name="rgp_pricing" placeholder="One-time setup|$600 to $1,800">%s</textarea></label><br>'
			. '<span class="description">One <code>label|value</code> per line. Leave empty for no table.</span></p>',
			esc_textarea( get_post_meta( $p->ID, '_rgp_pricing', true ) )
		);
	}, 'rgp_case_study' );
} );
add_action( 'save_post', function ( $id ) {
	if ( ! isset( $_POST['rgp_meta_n'] ) || ! wp_verify_nonce( $_POST['rgp_meta_n'], 'rgp_meta' ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	foreach ( array( 'role', 'rating', 'takeaway', 'moment', 'client', 'before', 'after', 'result', 'tools', 'pricing' ) as $k ) {
		if ( isset( $_POST[ 'rgp_' . $k ] ) ) { update_post_meta( $id, '_rgp_' . $k, sanitize_textarea_field( wp_unslash( $_POST[ 'rgp_' . $k ] ) ) ); }
	}
	if ( isset( $_POST['rgp_hero'] ) ) { update_post_meta( $id, '_rgp_hero', esc_url_raw( wp_unslash( $_POST['rgp_hero'] ) ) ); }
	update_post_meta( $id, '_rgp_callflow', empty( $_POST['rgp_callflow'] ) ? '' : '1' );
	update_post_meta( $id, '_rgp_walkthrough', empty( $_POST['rgp_walkthrough'] ) ? '' : '1' );
} );

/* Leads list columns */
add_filter( 'manage_rgp_lead_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Name', 'rgp_email' => 'Email', 'rgp_type' => 'Type', 'rgp_service' => 'Service', 'date' => 'Date' );
} );
add_action( 'manage_rgp_lead_posts_custom_column', function ( $col, $id ) {
	if ( 'rgp_email' === $col ) { echo esc_html( get_post_meta( $id, '_rgp_email', true ) ); }
	if ( 'rgp_type' === $col ) { echo esc_html( get_post_meta( $id, '_rgp_type', true ) ); }
	if ( 'rgp_service' === $col ) { echo esc_html( get_post_meta( $id, '_rgp_service', true ) ); }
}, 10, 2 );

/* ---------- Settings ---------- */
add_action( 'admin_menu', function () {
	add_options_page( 'RansTech Settings', 'RansTech Settings', 'manage_options', 'rgp', 'rgp_settings_page' );
} );
add_action( 'admin_init', function () {
	register_setting( 'rgp_group', 'rx_webhook_url', array( 'sanitize_callback' => 'esc_url_raw' ) );
	register_setting( 'rgp_group', 'rgp_opts', array( 'sanitize_callback' => function ( $in ) {
		$out = array();
		foreach ( rgp_defaults() as $k => $d ) {
			$v = isset( $in[ $k ] ) ? wp_unslash( $in[ $k ] ) : '';
			if ( in_array( $k, array( 'voice_audio', 'magnet_file', 'announce_url', 'og_image' ), true ) ) { $out[ $k ] = esc_url_raw( $v ); }
			elseif ( in_array( $k, array( 'stats', 'home_desc', 'wa_message' ), true ) ) { $out[ $k ] = sanitize_textarea_field( $v ); }
			elseif ( 'email' === $k ) { $out[ $k ] = sanitize_email( $v ); }
			// GitHub token: keep only token-safe characters, never echo it back in a URL.
			elseif ( 'github_token' === $k ) { $out[ $k ] = preg_replace( '/[^A-Za-z0-9_]/', '', $v ); }
			elseif ( 'accent' === $k ) { $out[ $k ] = sanitize_hex_color( $v ) ?: $d; }
			elseif ( 'whatsapp' === $k ) { $out[ $k ] = preg_replace( '/\D/', '', $v ); }
			else { $out[ $k ] = sanitize_text_field( $v ); }
		}
		foreach ( array( 'announce_on', 'show_wa', 'show_top' ) as $k ) { $out[ $k ] = empty( $in[ $k ] ) ? '' : '1'; }
		return $out;
	} ) );
} );
function rgp_settings_page() {
	$fields = array(
		'email' => array( 'Notification email', 'text' ), 'whatsapp' => array( 'WhatsApp number (digits only, with country code)', 'text' ),
		'wa_message' => array( 'WhatsApp pre-filled message', 'textarea' ),
		'demo_phone' => array( 'Demo phone number (shows a "Call our demo" button)', 'text' ), 'voice_audio' => array( 'Voice demo audio URL (optional; the Voice demo setting in the Customizer is used if that is empty)', 'text' ),
		'magnet_file' => array( 'Lead magnet file URL (PDF in Media; optional, an email with 5 tasks is sent anyway)', 'text' ), 'accent' => array( 'Accent colour', 'color' ),
		'ga_id' => array( 'Google Analytics 4 ID (G-XXXXXXX) - loads only after cookie consent', 'text' ),
		'announce_txt' => array( 'Announcement bar text', 'text' ), 'announce_url' => array( 'Announcement bar link', 'text' ),
		'home_title' => array( 'Home page SEO title', 'text' ), 'home_desc' => array( 'Default meta description', 'textarea' ),
		'og_image' => array( 'Social share image URL (1200x630)', 'text' ), 'stats' => array( 'Stats, one per line as value|label', 'textarea' ),
		'github_token' => array( 'GitHub token for the Tools page (optional). A read-only fine-grained token for public repositories. Without it, GitHub allows 60 lookups an hour, which is plenty for a handful of tools.', 'password' ),
	);
	$checks = array( 'announce_on' => 'Show announcement bar', 'show_wa' => 'Floating WhatsApp button', 'show_top' => 'Back to top button' );
	echo '<div class="wrap"><h1>RansTech Settings</h1><form method="post" action="options.php">';
	settings_fields( 'rgp_group' );
	echo '<table class="form-table">';
	foreach ( $fields as $k => $f ) {
		echo '<tr><th>' . esc_html( $f[0] ) . '</th><td>';
		if ( 'textarea' === $f[1] ) { printf( '<textarea class="large-text" rows="3" name="rgp_opts[%s]">%s</textarea>', esc_attr( $k ), esc_textarea( rgp_opt( $k ) ) ); }
		else { printf( '<input class="regular-text" type="%s" name="rgp_opts[%s]" value="%s">', esc_attr( $f[1] ), esc_attr( $k ), esc_attr( rgp_opt( $k ) ) ); }
		echo '</td></tr>';
	}
	foreach ( $checks as $k => $l ) {
		printf( '<tr><th>%s</th><td><input type="checkbox" name="rgp_opts[%s]" value="1" %s></td></tr>', esc_html( $l ), esc_attr( $k ), checked( rgp_opt( $k ), '1', false ) );
	}
	echo '<tr><th>n8n webhook URL (lead forms)</th><td><input class="regular-text" type="url" name="rx_webhook_url" value="' . esc_attr( get_option( 'rx_webhook_url', '' ) ) . '" placeholder="https://your-n8n.example/webhook/...">';
	echo '<p class="description">Every form submission is also sent here as JSON. Leave empty to only email and save the lead.</p></td></tr>';
	echo '</table>';
	echo '<p class="description">The booking link, contact email and LinkedIn link are in the Customizer, in the Contact section.</p>';
	submit_button();
	$msg = isset( $_GET['rgp_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['rgp_msg'] ) ) : '';
	if ( $msg ) { echo '<p><strong>' . esc_html( $msg ) . '</strong></p>'; }
	echo '<h2>Demo content</h2><p>Creates clearly marked sample testimonials, case studies and a private "Growth Pack Demo" page (visible only to logged-in admins) showing every feature. Replace or remove before launch.</p>';
	echo '<p><a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rgp_seed_demo' ), 'rgp_demo' ) ) . '">Install demo content</a> ';
	echo '<a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rgp_remove_demo' ), 'rgp_demo' ) ) . '" onclick="return confirm(\'Delete all demo content?\')">Remove demo content</a></p>';
	echo '<h2>Case study: AI receptionist for plumbers</h2><p>Creates one published entry describing the plumbing receptionist, with two images and the animated call replay. It is written as a service walkthrough, not a client result, and the page says so. Edit it after importing to add a real client story and real numbers.</p>';
	echo '<p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rt_seed_plumbing_case' ), 'rgp_demo' ) ) . '">Create the plumbing case study</a></p>';
	echo '<h2>Current testimonials</h2><p>Copies the six testimonials shown on the home page into Testimonials as real, editable entries (safe to click twice).</p>';
	echo '<p><a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=rgp_import_testimonials' ), 'rgp_demo' ) ) . '">Import current testimonials</a></p>';
	echo '<h2>Shortcodes</h2><p><code>[rgp_contact_form]</code> <code>[rgp_lead_magnet]</code> <code>[rgp_testimonials]</code> <code>[rgp_case_studies]</code> <code>[rgp_stats]</code> <code>[rgp_voice_demo]</code> <code>[rgp_savings_calculator]</code> <code>[rx_lead_form]</code></p></form></div>';
}


/**
 * The site's privacy policy URL.
 *
 * WordPress names the page under Settings -> Privacy; if one is set it is used,
 * because that page may not be called "privacy-policy". Linking a hard-coded
 * slug produced a dead link on the live site.
 *
 * @return string URL, or '' when the site has no privacy page yet.
 */
function rgp_privacy_url() {
	$id = (int) get_option( 'wp_page_for_privacy_policy' );
	if ( $id ) {
		$url = get_permalink( $id );
		if ( $url ) {
			return $url;
		}
	}
	$page = get_page_by_path( 'privacy-policy' );
	if ( $page ) {
		return get_permalink( $page );
	}
	return '';
}

/**
 * Warn in wp-admin when one IP is using a large share of the hourly allowance.
 *
 * The form limit is per IP (5/hour), and a whole office or mobile carrier can
 * share one address. When that happens genuine visitors get "Too many
 * submissions" and the lead is lost silently, so say so where it will be seen.
 */
add_action( 'admin_notices', function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-rgp_lead' !== $screen->id ) {
		return;
	}
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	if ( ! $ip ) {
		return;
	}
	$n = (int) get_transient( 'rgp_rl_' . md5( $ip ) );
	if ( $n < 5 ) {
		return;
	}
	printf(
		'<div class="notice notice-warning"><p><strong>%s</strong> %s</p></div>',
		esc_html__( 'Your IP has used all 5 form submissions for this hour.', 'ranstech-digital' ),
		esc_html__( 'That limit is per visitor IP and is meant to stop spam. If several people share one connection (an office, or a mobile network), they share this allowance too, and a real enquiry can be refused. The limit lives in inc/growth-pack.php if it needs raising.', 'ranstech-digital' )
	);
} );

/* ---------- Assets ---------- */
add_action( 'wp_enqueue_scripts', function () {
	$ver = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'ranstech-extras', get_theme_file_uri( 'assets/css/extras.css' ), array( 'ranstech-style' ), $ver );
	wp_add_inline_style( 'ranstech-extras', ':root{--rgp-accent:' . esc_attr( rgp_opt( 'accent' ) ) . ';}' );
	wp_enqueue_script( 'ranstech-extras', get_theme_file_uri( 'assets/js/extras.js' ), array( 'ranstech-main' ), $ver, true );
	wp_localize_script( 'ranstech-extras', 'RGP', array( 'ajax' => admin_url( 'admin-ajax.php' ), 'ga' => rgp_opt( 'ga_id' ) ) );
} );

/* ---------- Form handling ---------- */
add_action( 'wp_ajax_nopriv_rgp_submit', 'rgp_submit' );
add_action( 'wp_ajax_rgp_submit', 'rgp_submit' );
function rgp_submit() {
	// JS sends ajax=1 and gets JSON; without JS the visitor is sent back to the page.
	$ajax = ! empty( $_POST['ajax'] );
	$back = wp_get_referer() ? remove_query_arg( 'rgp_sent', wp_get_referer() ) : home_url( '/' );
	$end  = function ( $ok, $payload ) use ( $ajax, $back ) {
		if ( $ajax ) {
			$ok ? wp_send_json_success( $payload ) : wp_send_json_error( $payload );
		}
		$msg = is_array( $payload ) ? ( isset( $payload['msg'] ) ? $payload['msg'] : '' ) : $payload;
		// add_query_arg() encodes for us; pre-encoding here would be encoded twice.
		wp_safe_redirect( add_query_arg( array( 'rgp_sent' => $ok ? '1' : '0', 'rgp_msg' => $msg ), $back ) . '#contact' );
		exit;
	};

	$type = isset( $_POST['form_type'] ) ? sanitize_key( $_POST['form_type'] ) : '';
	if ( ! in_array( $type, array( 'contact', 'magnet', 'callback' ), true ) ) { $end( false, 'Invalid form.' ); }
	if ( ! empty( $_POST['website'] ) ) { $end( true, array( 'msg' => 'Thanks!' ) ); } // honeypot
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'x';
	$key = 'rgp_rl_' . md5( $ip );
	$n   = (int) get_transient( $key );
	if ( $n >= 5 ) { $end( false, 'Too many submissions. Please try again later.' ); }

	$d = array();
	foreach ( array( 'name', 'email', 'phone', 'service' ) as $k ) { $d[ $k ] = isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : ''; }
	$d['message'] = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	// Cut on characters, not bytes, so multibyte text is never truncated mid-character.
	if ( function_exists( 'mb_substr' ) ) {
		if ( mb_strlen( $d['message'], 'UTF-8' ) > 5000 ) { $d['message'] = mb_substr( $d['message'], 0, 5000, 'UTF-8' ); }
	} elseif ( strlen( $d['message'] ) > 5000 ) {
		$d['message'] = substr( $d['message'], 0, 5000 );
		// Drop any partial trailing UTF-8 sequence rather than sending invalid bytes to the CRM.
		$d['message'] = preg_replace( '/[\x80-\xBF]+$/', '', $d['message'] );
		$d['message'] = preg_replace( '/[\xC0-\xFF]$/', '', $d['message'] );
	}
	if ( 'callback' === $type ) {
		if ( strlen( preg_replace( '/\D/', '', $d['phone'] ) ) < 7 ) { $end( false, 'Please enter a valid phone number.' ); }
	} elseif ( ! is_email( $d['email'] ) ) { $end( false, 'Please enter a valid email.' ); }
	if ( 'contact' === $type && ( '' === $d['name'] || strlen( $d['message'] ) < 5 ) ) { $end( false, 'Please fill in your name and a short message.' ); }

	// Only count submissions that reached this point: a visitor fixing a typo must not
	// burn their own quota, otherwise five honest typos block them for an hour.
	set_transient( $key, $n + 1, HOUR_IN_SECONDS );

	// Save the lead (Leads menu in wp-admin).
	$id = wp_insert_post( array( 'post_type' => 'rgp_lead', 'post_status' => 'publish', 'post_title' => $d['name'] ?: ( $d['email'] ?: $d['phone'] ) ) );
	if ( $id && ! is_wp_error( $id ) ) {
		$d['type'] = $type;
		foreach ( $d as $k => $v ) { update_post_meta( $id, '_rgp_' . $k, $v ); }
	}
	$d['type'] = $type;

	// Email the team.
	$to   = apply_filters( 'ranstech_lead_recipient', rgp_opt( 'email' ), $type );
	$body = "New {$type} lead\n\nName: {$d['name']}\nEmail: {$d['email']}\nPhone: {$d['phone']}\nService: {$d['service']}\n\nMessage:\n{$d['message']}\n";
	$hdr  = array();
	if ( is_email( $d['email'] ) ) { $hdr[] = 'Reply-To: ' . $d['name'] . ' <' . $d['email'] . '>'; }
	wp_mail( $to, '[RansTech] New ' . $type . ' lead' . ( $d['name'] ? ' from ' . $d['name'] : '' ), $body, $hdr );

	// Forward to n8n (Settings -> RansTech Settings, or RTSU_WEBHOOK_URL in wp-config.php).
	ranstech_send_webhook( $d, $back );

	$resp = array( 'msg' => 'Thanks! We will get back to you shortly.' );
	if ( 'callback' === $type ) { $resp['msg'] = 'Thanks! Ava will call you back shortly.'; }
	if ( 'magnet' === $type ) {
		$tasks = "1. Instant lead replies: send a reply and notify your team the moment a form is submitted.\n2. Missed-call text-back: auto-SMS anyone you could not answer.\n3. CRM data entry: push every enquiry into your CRM without copy-paste.\n4. Appointment reminders: automatic confirmations and reminders cut no-shows.\n5. Weekly reporting: a scheduled summary of leads, jobs and follow-ups in your inbox.";
		$link  = rgp_opt( 'magnet_file' ) ? "\n\nDownload the printable checklist: " . rgp_opt( 'magnet_file' ) : '';
		wp_mail( $d['email'], '5 tasks you can automate this week', "Hi" . ( $d['name'] ? ' ' . $d['name'] : '' ) . ",\n\nHere is your checklist:\n\n" . $tasks . $link . "\n\nWant help setting any of these up? Book a call: " . ranstech_booking_url() . "\n\nRansTech Digital" );
		$resp['msg'] = 'Check your inbox: your checklist is on its way.';
		if ( rgp_opt( 'magnet_file' ) ) { $resp['download'] = rgp_opt( 'magnet_file' ); }
	} elseif ( 'contact' === $type ) {
		$resp['msg'] = 'Thanks! Your message has been sent. We’ll be in touch soon.';
	}
	$end( true, $resp );
}

/* n8n webhook: option "rx_webhook_url" or constant RTSU_WEBHOOK_URL. Both old payload key sets are included. */
function ranstech_send_webhook( $d, $source = '' ) {
	$url = get_option( 'rx_webhook_url', '' );
	if ( ! $url && defined( 'RTSU_WEBHOOK_URL' ) ) { $url = RTSU_WEBHOOK_URL; }
	if ( ! $url ) { return; }
	$payload = array(
		'name'     => isset( $d['name'] ) ? $d['name'] : '',
		'email'    => isset( $d['email'] ) ? $d['email'] : '',
		'phone'    => isset( $d['phone'] ) ? $d['phone'] : '',
		'interest' => isset( $d['service'] ) ? $d['service'] : '',
		'service'  => isset( $d['service'] ) ? $d['service'] : '',
		'business' => '',
		'message'  => isset( $d['message'] ) ? $d['message'] : '',
		'type'     => isset( $d['type'] ) ? $d['type'] : '',
		'source'   => $source,
		'time'     => gmdate( 'c' ),
	);
	wp_remote_post( $url, array(
		'timeout'  => 8,
		'blocking' => false,
		'headers'  => array( 'Content-Type' => 'application/json' ),
		'body'     => wp_json_encode( $payload ),
	) );
}

/*
 * The shortcode forms post to admin-ajax.php so they also work with JavaScript
 * switched off: rgp_submit() answers JSON to an AJAX request and redirects back
 * to the page with a message otherwise. Without method/action the browser
 * re-submitted the fields to the current URL as a GET, so the form did nothing
 * at all and the no-JS branch of rgp_submit() could never be reached.
 */
function rgp_form_open( $type ) {
	return '<form class="rgp-form" data-type="' . esc_attr( $type ) . '" method="post" action="' . esc_url( admin_url( 'admin-ajax.php' ) ) . '" novalidate><input type="hidden" name="action" value="rgp_submit"><input type="hidden" name="form_type" value="' . esc_attr( $type ) . '"><div class="rgp-hp" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>';
}
function rgp_form_close( $label ) {
	/*
	 * The status line is always printed (the AJAX handler writes into it), and it
	 * carries the result of a no-JS submission, which rgp_submit() passes back as
	 * rgp_sent / rgp_msg after redirecting.
	 */
	$class = 'rgp-status';
	$msg   = '';
	if ( isset( $_GET['rgp_sent'] ) ) {
		$sent = sanitize_key( wp_unslash( $_GET['rgp_sent'] ) );
		if ( '1' === $sent || '0' === $sent ) {
			$class .= '1' === $sent ? ' ok is-ok' : ' err is-err';
			$msg    = isset( $_GET['rgp_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['rgp_msg'] ) ) : '';
		}
	}
	return '<button type="submit" class="rgp-btn">' . esc_html( $label ) . '</button><p class="' . esc_attr( $class ) . '" role="status" aria-live="polite">' . esc_html( $msg ) . '</p></form>';
}

/* ---------- Shortcodes ---------- */
add_shortcode( 'rgp_contact_form', function () {
	$services = array( 'n8n Automation', 'AI Agents', 'CRM Automation', 'Voice Agents / AI Receptionist', 'Web Development', 'Something else' );
	$o = '<div class="rgp-card rgp-formwrap">' . rgp_form_open( 'contact' );
	$o .= '<label>Name<input type="text" name="name" required></label><label>Email<input type="email" name="email" required></label>';
	$o .= '<label>Service<select name="service">';
	foreach ( $services as $s ) { $o .= '<option>' . esc_html( $s ) . '</option>'; }
	$o .= '</select></label><label>Message<textarea name="message" rows="5" required></textarea></label>';
	return $o . rgp_form_close( 'Send message' ) . '</div>';
} );
add_shortcode( 'rgp_lead_magnet', function () {
	$o = '<div class="rgp-card rgp-magnet"><h3>Free checklist: 5 tasks you can automate this week</h3><p>Enter your email and we will send it straight away.</p>' . rgp_form_open( 'magnet' );
	$o .= '<label>Email<input type="email" name="email" required></label>';
	return $o . rgp_form_close( 'Send me the checklist' ) . '</div>';
} );
add_shortcode( 'rgp_testimonials', function ( $atts ) {
	$args = array( 'post_type' => 'rgp_testimonial', 'numberposts' => 12 );
	if ( is_array( $atts ) && ! empty( $atts['real'] ) ) { $args['meta_query'] = array( array( 'key' => '_rgp_demo', 'compare' => 'NOT EXISTS' ) ); }
	$q = get_posts( $args );
	if ( ! $q ) { return ''; }
	$o = '<div class="rgp-grid">';
	foreach ( $q as $p ) {
		$r = max( 1, min( 5, (int) get_post_meta( $p->ID, '_rgp_rating', true ) ?: 5 ) );
		$stars = '';
		for ( $star = 1; $star <= 5; $star++ ) {
			$stars .= '<span class="rgp-star' . ( $star <= $r ? ' is-on' : '' ) . '"></span>';
		}
		$o .= '<figure class="rgp-card rgp-review"><div class="rgp-stars" role="img" aria-label="' . $r . ' out of 5">' . $stars . '</div>';
		$o .= '<blockquote>' . wp_kses_post( wpautop( $p->post_content ) ) . '</blockquote>';
		if ( has_post_thumbnail( $p ) ) { $o .= get_the_post_thumbnail( $p, 'medium', array( 'class' => 'rgp-shot', 'loading' => 'lazy' ) ); }
		$o .= '<figcaption><strong>' . esc_html( $p->post_title ) . '</strong><span>' . esc_html( get_post_meta( $p->ID, '_rgp_role', true ) ) . '</span></figcaption></figure>';
	}
	return $o . '</div>';
} );
add_shortcode( 'rgp_case_studies', function ( $atts ) {
	/*
	 * Same cards as /case-studies/, so a case study placed in a page, post or
	 * widget looks like the ones on the case studies page and links to the same
	 * /case-study/{slug}/ page. This used to be a second renderer with its own
	 * markup, which drifted from the real one.
	 */
	$atts = shortcode_atts( array( 'limit' => 6, 'real' => '' ), (array) $atts, 'rgp_case_studies' );
	if ( ! function_exists( 'ranstech_case_studies' ) ) { return ''; }
	$studies = ranstech_case_studies( array( 'limit' => (int) $atts['limit'] ) );
	if ( $atts['real'] ) {
		$studies = array_values( array_filter( $studies, function ( $cs ) {
			return '1' !== get_post_meta( $cs['id'], '_rgp_demo', true );
		} ) );
	}
	if ( ! $studies ) { return ''; }
	$o = '<div class="cs-list cs-list--shortcode">';
	foreach ( $studies as $i => $cs ) {
		$o .= ranstech_render_case_study( $cs, $i + 1, false );
	}
	return $o . '</div>';
} );
add_shortcode( 'rgp_stats', function () {
	$o = '<div class="rgp-stats">';
	foreach ( preg_split( '/\r\n|\r|\n/', rgp_opt( 'stats' ) ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( count( $parts ) < 2 || '' === $parts[0] ) { continue; }
		// data-rgp-count drives the count-up JS and needs the bare number; the visible
		// label keeps whatever the admin typed (e.g. "24/7" or "200+"). Anything the JS
		// cannot parse (24/7, 1,200, N/A) is not animated, so it stays readable.
		$raw  = $parts[0];
		$num  = preg_match( '/^\d+$/', $raw ) ? $raw : '';
		$o   .= '<div class="rgp-stat"><strong data-rgp-count="' . esc_attr( $num ) . '" data-rgp-label="' . esc_attr( $raw ) . '">' . esc_html( $raw ) . '</strong><span>' . esc_html( $parts[1] ) . '</span></div>';
	}
	return $o . '</div>';
} );
add_shortcode( 'rgp_voice_demo', function () {
	$o = '<div class="rgp-card rgp-voice"><h3>Hear Ava in action</h3>';
	// Same order as the homepage player: a recorded demo file, then the recorded
	// line clips that ship in assets/audio/, and only then the device voice.
	$audio = ranstech_voice_audio_url();
	$clips = function_exists( 'ranstech_voice_demo_clips' ) ? ranstech_voice_demo_clips() : array();
	if ( $audio ) { $o .= '<audio controls preload="none" src="' . esc_url( $audio ) . '"></audio>'; }
	elseif ( $clips ) {
		$urls = array();
		foreach ( $clips as $clip ) { $urls[] = $clip[1]; }
		$o .= '<p><button type="button" class="rgp-btn rgp-speak" data-clips="' . esc_attr( wp_json_encode( $urls ) ) . '">Play sample call</button></p>'
			. '<p><small>Real recorded call, two speakers. Your final agent is named, voiced and scripted for your brand.</small></p>';
	} else {
		$script = array();
		foreach ( ranstech_voice_script() as $l ) { $script[] = ( 'ai' === $l[0] ? 'A|' : 'C|' ) . $l[1]; }
		$o .= '<p><button type="button" class="rgp-btn rgp-speak" data-script="' . esc_attr( wp_json_encode( $script ) ) . '">Play sample call</button></p><p><small>Sample voice generated by your device, because no recording is deployed yet. Upload an MP3 in Settings, under RansTech Settings, to replace it.</small></p>';
	}
	if ( rgp_opt( 'demo_phone' ) ) { $o .= '<p><a class="rgp-btn" href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', rgp_opt( 'demo_phone' ) ) ) . '">Call our demo number: ' . esc_html( rgp_opt( 'demo_phone' ) ) . '</a></p>'; }
	$o .= '<p>Or get a callback from Ava on your phone:</p>' . rgp_form_open( 'callback' ) . '<label>Your phone number<input type="tel" name="phone" required></label><label>Name (optional)<input type="text" name="name"></label>';
	return $o . rgp_form_close( 'Call me' ) . '</div>';
} );
add_shortcode( 'rgp_savings_calculator', function () {
	return '<div class="rgp-card rgp-calc"><h3>What do missed calls cost you?</h3>'
	. '<label>Missed calls per week<input type="number" min="0" value="10" data-calc="calls"></label>'
	. '<label>Average job value ($)<input type="number" min="0" value="350" data-calc="value"></label>'
	. '<label>Share of callers who would have booked (%)<input type="number" min="0" max="100" value="40" data-calc="rate"></label>'
	. '<p class="rgp-calc-out">Estimated revenue lost: <strong data-calc-out>$0</strong> / month</p><p><small>Illustrative estimate based on your inputs.</small></p></div>';
} );

/* ---------- Front-end extras ---------- */
add_action( 'wp_body_open', function () {
	if ( rgp_opt( 'announce_on' ) && rgp_opt( 'announce_txt' ) ) {
		$t = esc_html( rgp_opt( 'announce_txt' ) );
		if ( rgp_opt( 'announce_url' ) ) { $t = '<a href="' . esc_url( rgp_opt( 'announce_url' ) ) . '">' . $t . '</a>'; }
		echo '<div class="rgp-announce" hidden>' . $t . '<button type="button" class="rgp-announce__close" aria-label="Dismiss"><span aria-hidden="true"></span></button></div>';
	}
} );
add_action( 'wp_footer', function () {
	echo '<div class="rgp-float">';
	if ( rgp_opt( 'show_top' ) ) { echo '<button type="button" class="rgp-top" aria-label="Back to top" hidden><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V6m0 0l-6 6m6-6l6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg></button>'; }
	$wa_link = function_exists( 'ranstech_whatsapp_link' ) ? ranstech_whatsapp_link( rgp_opt( 'whatsapp' ) ) : '';
	if ( rgp_opt( 'show_wa' ) && $wa_link ) {
		$wa = $wa_link . '?text=' . rawurlencode( rgp_opt( 'wa_message' ) );
		echo '<a class="rgp-wa" href="' . esc_url( $wa ) . '" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">'
			. '<span class="rgp-wa__label"><strong>Chat on WhatsApp</strong><small>Talk to a real person</small></span>'
			. '<span class="rgp-wa__icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg><i class="rgp-wa__dot" aria-hidden="true"></i></span>'
			. '</a>';
	}
	echo '</div>';
	if ( rgp_opt( 'ga_id' ) ) {
		$privacy  = rgp_privacy_url();
		$sentence = $privacy
			? 'We use cookies for analytics to improve this site. See our <a href="' . esc_url( $privacy ) . '">Privacy Policy</a>.'
			: 'We use cookies for analytics to improve this site.';
		echo '<div class="rgp-cookie" hidden><p>' . $sentence . '</p><button type="button" data-c="yes">Accept</button><button type="button" data-c="no">Decline</button></div>';
	}
} );

/* ---------- SEO basics (skipped when an SEO plugin is active) ---------- */
function rgp_has_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' );
}
add_filter( 'pre_get_document_title', function ( $t ) {
	// /page/2/ of the blog home is the post list, not the marketing page.
	if ( ! rgp_has_seo_plugin() && is_front_page() && ! is_paged() && rgp_opt( 'home_title' ) ) { return rgp_opt( 'home_title' ); }
	// Theme routes are not "singular", so WordPress would title them as the site name.
	if ( function_exists( 'ranstech_is_tools_view' ) && ranstech_is_tools_view() ) {
		return __( 'Tools', 'ranstech-digital' ) . ' | ' . get_bloginfo( 'name' );
	}
	if ( function_exists( 'ranstech_is_case_studies_view' ) && ranstech_is_case_studies_view() ) {
		return __( 'Case Studies', 'ranstech-digital' ) . ' | ' . get_bloginfo( 'name' );
	}
	// Any other routed page (the YouTube SEO sub-service registers one).
	$route = apply_filters( 'ranstech_seo_route_meta', array() );
	if ( is_array( $route ) && ! empty( $route['title'] ) ) {
		return $route['title'] . ' | ' . get_bloginfo( 'name' );
	}
	return $t;
} );
add_action( 'wp_head', function () {
	if ( rgp_has_seo_plugin() ) { return; }
	$title = wp_get_document_title();
	$desc  = rgp_opt( 'home_desc' );
	if ( is_singular() && ! is_front_page() ) {
		$p = get_queried_object();
		$d = has_excerpt( $p ) ? get_the_excerpt( $p ) : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $p->post_content ) ), 28, '…' );
		if ( $d ) { $desc = $d; }
	}
	/*
	 * Every view has its own URL. Falling back to the homepage for anything that
	 * was not singular made a search result, a 404 and page 2 of an archive all
	 * claim to be "http://site/" in og:url and in the canonical tag added below.
	 */
	if ( is_singular() ) {
		$url = get_permalink();
	} elseif ( is_front_page() && ! is_paged() ) {
		$url = home_url( '/' );
	} else {
		$url = get_pagenum_link( max( 1, (int) get_query_var( 'paged' ) ) );
	}

	/*
	 * The tools and case studies routes are rendered by the theme, not by a
	 * WordPress page, so is_singular() is false and a shared link would preview
	 * as the homepage. Name them properly instead.
	 */
	if ( function_exists( 'ranstech_is_tools_view' ) && ranstech_is_tools_view() ) {
		$url   = home_url( '/tools/' );
		$title = __( 'Free tools we build and use', 'ranstech-digital' );
		$desc  = __( 'Small, focused utilities we made for our own work and released for anyone to use. Download, read the source, do what you like with them.', 'ranstech-digital' );
	} elseif ( function_exists( 'ranstech_is_case_studies_view' ) && ranstech_is_case_studies_view() ) {
		$url   = home_url( '/case-studies/' );
		$title = __( 'Case studies', 'ranstech-digital' );
		$desc  = __( 'Real problems, the systems we built, and the difference they made.', 'ranstech-digital' );
	}

	/*
	 * Other theme routes describe themselves through this filter, so a new
	 * sub-service page only has to register its own copy (see
	 * inc/youtube-seo.php) instead of adding another branch here.
	 */
	$route = apply_filters( 'ranstech_seo_route_meta', array() );
	if ( is_array( $route ) && ! empty( $route['url'] ) ) {
		$url   = $route['url'];
		$title = ! empty( $route['title'] ) ? $route['title'] : $title;
		$desc  = ! empty( $route['desc'] ) ? $route['desc'] : $desc;
	}
	/*
	 * Core prints rel=canonical for singular content only, and a search result or
	 * page 2 of an archive was left with none at all. The YouTube SEO route
	 * prints its own, so it is skipped here.
	 */
	$rt_youtube_view = function_exists( 'ranstech_is_youtube_seo_view' ) && ranstech_is_youtube_seo_view();
	if ( ! is_singular() && ! $rt_youtube_view ) {
		echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
	}

	/* Search results and the 404 page should not be indexed. */
	if ( is_search() || is_404() ) {
		echo '<meta name="robots" content="noindex, follow">' . "\n";
	}

	echo "\n<meta name=\"description\" content=\"" . esc_attr( $desc ) . "\">\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '"><meta property="og:description" content="' . esc_attr( $desc ) . '"><meta property="og:url" content="' . esc_url( $url ) . "\">\n";
	/*
	 * A case study is an article, and its own picture is the best preview image:
	 * a share of /case-study/{slug}/ used to preview as a generic website with
	 * no image at all.
	 */
	$og_type  = is_singular( array( 'post', 'rgp_case_study' ) ) ? 'article' : 'website';
	$og_image = rgp_opt( 'og_image' );
	if ( ! $og_image && is_singular( 'rgp_case_study' ) ) {
		$og_image = (string) get_post_meta( get_queried_object_id(), '_rgp_hero', true );
		if ( $og_image && function_exists( 'ranstech_case_media_url' ) ) {
			$og_image = ranstech_case_media_url( $og_image );
		}
	}
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '">';
	if ( $og_image ) { echo '<meta property="og:image" content="' . esc_url( $og_image ) . '">'; }
	echo '<meta name="twitter:card" content="' . ( $og_image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
}, 1 );


/* ---------- Demo content (sample data, clearly marked, removable) ---------- */
function rgp_demo_redirect( $m ) {
	// add_query_arg() encodes, and rgp_settings_page() reads $_GET already decoded.
	wp_safe_redirect( add_query_arg( 'rgp_msg', $m, admin_url( 'options-general.php?page=rgp' ) ) );
	exit;
}
add_action( 'admin_post_rgp_seed_demo', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'rgp_demo' ) ) { wp_die( 'Not allowed.' ); }
	if ( get_posts( array( 'post_type' => array( 'rgp_testimonial', 'rgp_case_study', 'page' ), 'meta_key' => '_rgp_demo', 'meta_value' => '1', 'numberposts' => 1, 'post_status' => 'any' ) ) ) {
		rgp_demo_redirect( 'Demo content is already installed.' );
	}
	$t = array(
		array( '[DEMO] Sample Customer A', 'Plumbing company owner', 5, 'Placeholder review: we used to lose jobs when we were under a sink and could not answer the phone. Now every call gets answered and booked.' ),
		array( '[DEMO] Sample Customer B', 'Operations manager, home services', 5, 'Placeholder review: the n8n workflows save our team hours every week. Leads land in the CRM with no copy-paste.' ),
		array( '[DEMO] Sample Customer C', 'Small business owner', 4, 'Placeholder review: clear scope, quick delivery and a team that explains things in plain language.' ),
	);
	foreach ( $t as $x ) {
		$id = wp_insert_post( array( 'post_type' => 'rgp_testimonial', 'post_status' => 'publish', 'post_title' => $x[0], 'post_content' => $x[3] ) );
		update_post_meta( $id, '_rgp_role', $x[1] ); update_post_meta( $id, '_rgp_rating', $x[2] ); update_post_meta( $id, '_rgp_demo', '1' );
	}
	/*
	 * Case studies: a single draft, kept as a private/unpublished starter rather
	 * than a set of invented clients. It is the template for a real project, so
	 * the demo installer still helps without putting fiction on the live page.
	 */
	$id = wp_insert_post( array(
		'post_type'    => 'rgp_case_study',
		'post_status'  => 'draft',
		'post_title'   => 'Case study draft (fill in a real project)',
		'post_content' => "Opening paragraph: who they are and what was going wrong, in their words.\n\nWhat we built and how it works.\n\nWhat changed for them, and one detail only someone on the project would know.",
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		update_post_meta( $id, '_rgp_client', 'Client name, or "a plumbing company in Dhaka" if unnamed' );
		update_post_meta( $id, '_rgp_result', 'The honest outcome, in words. Only use a number if you measured it.' );
		update_post_meta( $id, '_rgp_tools', 'n8n, HubSpot, Twilio' );
		update_post_meta( $id, '_rgp_demo', '1' );
	}
	$page = wp_insert_post( array(
		'post_type' => 'page', 'post_status' => 'private', 'post_title' => 'Growth Pack Demo',
		'post_content' => "<h2>Stats</h2>[rgp_stats]\n<h2>Testimonials</h2>[rgp_testimonials]\n<h2>Case studies</h2>[rgp_case_studies]\n<h2>Voice demo</h2>[rgp_voice_demo]\n<h2>Savings calculator</h2>[rgp_savings_calculator]\n<h2>Free checklist</h2>[rgp_lead_magnet]\n<h2>Contact</h2>[rgp_contact_form]",
	) );
	if ( $page ) { update_post_meta( $page, '_rgp_demo', '1' ); }
	rgp_demo_redirect( 'Demo content installed. View the private page "Growth Pack Demo" under Pages.' );
} );
/* ---------- One-click case study: AI receptionist for plumbing companies ---------- */
add_action( 'admin_post_rt_seed_plumbing_case', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'rgp_demo' ) ) {
		wp_die( 'Not allowed.' );
	}

	$title = 'The 11 p.m. leak, and who answers it';
	$slug  = 'ai-receptionist-plumbing-companies';

	// Idempotent: clicking twice updates the same entry instead of duplicating it.
	$existing = get_page_by_path( $slug, OBJECT, 'rgp_case_study' );
	if ( $existing ) {
		rgp_demo_redirect( 'That case study already exists. Opening the editor would be the next step; nothing was duplicated.' );
	}

	$id = wp_insert_post( array(
		'post_type'    => 'rgp_case_study',
		'post_status'  => 'publish',
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => ranstech_plumbing_case_content(),
	) );

	if ( ! $id || is_wp_error( $id ) ) {
		rgp_demo_redirect( 'Could not create the case study.' );
	}

	update_post_meta( $id, '_rgp_client', 'Plumbing service walkthrough' );
	update_post_meta( $id, '_rgp_walkthrough', '1' );
	update_post_meta( $id, '_rgp_tools', 'AI voice agent, n8n, CRM, SMS' );
	update_post_meta( $id, '_rgp_result', 'After-hours calls answered, emergencies flagged, details in the CRM before the morning.' );
	update_post_meta( $id, '_rgp_callflow', '1' );
	update_post_meta( $id, '_rgp_pricing', "One-time setup|$600 to $1,800\nMonthly maintenance|$150 to $300\nPhone + AI usage|Billed separately" );
	update_post_meta( $id, '_rgp_hero', get_theme_file_uri( 'assets/images/case-plumbing-night.jpg' ) );

	// Deliberately NOT flagged _rgp_demo: this is real, published thematic content
	// that the site stands behind. It is not a client result and does not claim one.
	delete_post_meta( $id, '_rgp_demo' );

	rgp_demo_redirect( 'Case study created. It is published: review it under Case Studies, then edit in a real client story when you have one.' );
} );

/* ---------- One-click import of the six current testimonials as real, editable entries ---------- */
add_action( 'admin_post_rgp_import_testimonials', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'rgp_demo' ) ) { wp_die( 'Not allowed.' ); }
	// array( quote, name, role, moment, takeaway )
	$rows = array(
		array( 'I used to dread Mondays because of the voicemail pile. Now the calls are already sorted by the time I get in, with the address and what\'s actually wrong. Honestly the best money I\'ve spent on the business this year.', 'Daniel Brooks', 'Owner, Brooks & Sons Plumbing', 'A pipe burst on a Sunday night and the agent still took the booking. Our tech arrived knowing exactly what he was walking into.' , 'Monday voicemail pile, gone' ),
		array( 'I was sceptical, I\'ll be honest. I thought callers would hang up the second they realised it wasn\'t a person. Nobody did. Two customers even left a review saying how friendly the call was.', 'Priya Nair', 'Operations Manager, ClearFlow Home Services', '' , 'Callers didn\'t hang up' ),
		array( 'We had leads sitting in three different spreadsheets and an inbox nobody checked. Ratul\'s team put it all into one workflow in about two weeks. I can finally see what\'s going on.', 'Marcus Webb', 'Founder, Webb Heating & Air', '' , 'One workflow in about 2 weeks' ),
		array( 'What I liked most is that they asked how we actually work before building anything. It doesn\'t feel like a template. And when I wanted the greeting changed, it was done the same day.', 'Sarah Whitlock', 'Office Manager, Whitlock Drainage', '' , 'Built around how they work' ),
		array( 'The missed-call text alone paid for itself in the first month. People reply to a text, they don\'t call back a number they don\'t recognise.', 'Tom Hendricks', 'Co-owner, Hendricks Rooter & Repair', '' , 'Paid for itself in month one' ),
		array( 'Communication was easy throughout. Clear updates, no jargon, and they were upfront about what the automation can and can\'t do. I appreciated that.', 'Elena Rossi', 'Director, Rossi Property Care', '' , 'Clear updates, no jargon' ),
	);
	$made = 0;
	$now  = time();
	foreach ( $rows as $i => $x ) {
		// get_page_by_title() is deprecated since WP 6.2; match on the post title instead.
		$exists = get_posts( array(
			'post_type'              => 'rgp_testimonial',
			'post_status'            => 'any',
			'numberposts'            => 1,
			'title'                  => $x[1],
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'update_post_meta_cache' => false,
		) );
		if ( $exists ) { continue; }
		$when = gmdate( 'Y-m-d H:i:s', $now - $i * 60 ); // first review = newest, so it shows first
		$id   = wp_insert_post( array( 'post_type' => 'rgp_testimonial', 'post_status' => 'publish', 'post_title' => $x[1], 'post_content' => $x[0], 'post_date' => $when ) );
		if ( $id && ! is_wp_error( $id ) ) {
			update_post_meta( $id, '_rgp_role', $x[2] ); update_post_meta( $id, '_rgp_rating', 5 );
			update_post_meta( $id, '_rgp_moment', $x[3] ); update_post_meta( $id, '_rgp_takeaway', $x[4] );
			$made++;
		}
	}
	rgp_demo_redirect( $made ? "Imported $made testimonials. Edit them under Testimonials." : 'These testimonials are already imported.' );
} );
add_action( 'admin_post_rgp_remove_demo', function () {
	if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'rgp_demo' ) ) { wp_die( 'Not allowed.' ); }
	$posts = get_posts( array( 'post_type' => array( 'rgp_testimonial', 'rgp_case_study', 'page' ), 'meta_key' => '_rgp_demo', 'meta_value' => '1', 'numberposts' => -1, 'post_status' => 'any' ) );
	foreach ( $posts as $p ) { wp_delete_post( $p->ID, true ); }
	rgp_demo_redirect( 'Demo content removed (' . count( $posts ) . ' items). Your real leads and content were not touched.' );
} );


/* ---------- [rx_lead_form] (from RansTech Extras) now shows the theme's contact form ---------- */
add_shortcode( 'rx_lead_form', function () {
	if ( is_front_page() ) { return ''; } // the homepage already has the form (#contact)
	ob_start();
	get_template_part( 'template-parts/contact-form' );
	return ob_get_clean();
} );
