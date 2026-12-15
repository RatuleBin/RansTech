<?php
/**
 * Front page: the full one-page site.
 */

/*
 * With "latest posts" as the front page, WordPress routes the blog home through
 * front-page.php as well, including /page/2/. The marketing page only belongs on
 * the first page: later pages are the post list, so the index template renders
 * them and the two do not compete as duplicate content.
 */
if ( is_paged() ) {
	include get_template_directory() . '/index.php';
	return;
}

$services = array(
	array( 'n8n Automation', 'Connect apps. Automate the routine.', 'Build connected workflows for lead intake, notifications, data sync and repetitive tasks.', '#74c1d9' ),
	array( 'AI Agents', 'Give your workflows a little intelligence.', 'Create AI-assisted systems that process information, support your team and take defined actions.', '#e7a954' ),
	array( 'CRM Automation', 'Keep your customer data working for you.', 'Organize leads, update records and automate follow-ups across your customer journey.', '#d66b5d' ),
	array( 'Voice Agents', 'Make every call a connected moment.', 'Handle customer conversations, collect details and pass the right information to your team.', '#74c1d9' ),
);

$benefits = array(
	array( '01', 'More time for real work', 'Routine calls, data entry, follow-ups and handoffs happen automatically, so your team can focus on customers.' ),
	array( '02', 'Faster customer response', 'Every enquiry gets an immediate, consistent response, even after hours or while your team is on the job.' ),
	array( '03', 'Fewer missed opportunities', 'Lead details are captured, qualified and routed into your CRM before interest has time to cool.' ),
	array( '04', 'A clearer operation', 'Connected tools create one reliable view of every customer, task and next step across the business.' ),
);

$capabilities = array(
	array( '24/7 AI Voice Agent', 'Always ready to help.', 'Answer common questions, capture caller details and route urgent requests at any hour.' ),
	array( 'Missed Call Automation', 'Keep the conversation.', 'Automatically send an SMS after a missed call so customers can get back in touch.' ),
	array( 'Lead Qualification', 'Know the priority.', 'Categorize leads by issue, service location and urgency.' ),
	array( 'Appointment Booking', 'Make the next step easy.', 'Capture booking requests based on your available schedule.' ),
	array( 'CRM Integration', 'Every detail in place.', 'Save customer information and call details directly to your CRM.' ),
	array( 'Follow-up Automation', 'Stay in touch.', 'Send automatic customer updates and appointment reminders.' ),
);

$faqs = ranstech_faqs();

$dialogue = ranstech_voice_script();
$voice_audio = ranstech_voice_audio_url();
// Recorded line-by-line clips (real voice). Empty when the files are not deployed.
$voice_clips = ranstech_voice_demo_clips();

$waveform = array( 14, 25, 40, 20, 56, 34, 66, 28, 48, 22, 58, 36, 72, 30, 48, 18, 62, 40, 54, 24, 68, 32, 45, 18, 52, 30, 60, 24, 42, 16 );

$flow_items  = array( 'Your tools & data', 'n8n workflows', 'AI + voice agents', 'Your CRM' );
$flow_labels = array( 'CONNECT', 'AUTOMATE', 'UNDERSTAND', 'ORGANIZE' );
$value_items = array( 'Connect your tools', 'Automate repetitive work', 'Keep the human touch' );

$journey = array(
	array( '01', 'A customer reaches out at 7 PM', 'Mark’s kitchen sink is leaking. He calls after hours, and your AI voice agent answers on the first ring instead of sending him to voicemail.' ),
	array( '02', 'AI + n8n do the busywork in seconds', 'The agent captures his address, flags the job as urgent and books the afternoon slot. n8n texts Mark a confirmation and creates his CRM record.' ),
	array( '03', 'Your team arrives fully informed', 'The technician sees the address, issue and urgency on their phone. Mark gets reminders and updates automatically, and nobody re-types a thing.' ),
);

/*
 * TESTIMONIALS
 * DEMO CONTENT: the names, companies and quotes below are placeholders so the
 * section looks finished while you build the site. Replace them with real client
 * feedback (with permission) before launch. Easiest way: add real entries under
 * Testimonials in wp-admin (title = name, editor = quote, "Role / company" box).
 * As soon as one real testimonial exists, the demo ones below are no longer shown.
 */
$testimonials = array();
if ( post_type_exists( 'rgp_testimonial' ) ) {
	$real_posts = get_posts( array(
		'post_type'   => 'rgp_testimonial',
		'numberposts' => 6,
		'meta_query'  => array( array( 'key' => '_rgp_demo', 'compare' => 'NOT EXISTS' ) ),
	) );
	foreach ( $real_posts as $tp ) {
		$testimonials[] = array(
			wp_strip_all_tags( $tp->post_content ),
			$tp->post_title,
			get_post_meta( $tp->ID, '_rgp_role', true ),
			get_post_meta( $tp->ID, '_rgp_moment', true ),
			get_post_meta( $tp->ID, '_rgp_takeaway', true ),
			get_the_post_thumbnail_url( $tp->ID, 'thumbnail' ),
		);
	}
}
$rt_testimonials_are_placeholders = false;
if ( ! $testimonials ) {
	$rt_testimonials_are_placeholders = true;
	$testimonials = array(
		array( 'I used to dread Mondays because of the voicemail pile. Now the calls are already sorted by the time I get in, with the address and what\'s actually wrong. Honestly the best money I\'ve spent on the business this year.', 'Daniel Brooks', 'Owner, Brooks & Sons Plumbing', 'A pipe burst on a Sunday night and the agent still took the booking. Our tech arrived knowing exactly what he was walking into.' ),
		array( 'I was sceptical, I\'ll be honest. I thought callers would hang up the second they realised it wasn\'t a person. Nobody did. Two customers even left a review saying how friendly the call was.', 'Priya Nair', 'Operations Manager, ClearFlow Home Services', '' ),
		array( 'We had leads sitting in three different spreadsheets and an inbox nobody checked. Ratul\'s team put it all into one workflow in about two weeks. I can finally see what\'s going on.', 'Marcus Webb', 'Founder, Webb Heating & Air', '' ),
		array( 'What I liked most is that they asked how we actually work before building anything. It doesn\'t feel like a template. And when I wanted the greeting changed, it was done the same day.', 'Sarah Whitlock', 'Office Manager, Whitlock Drainage', '' ),
		array( 'The missed-call text alone paid for itself in the first month. People reply to a text, they don\'t call back a number they don\'t recognise.', 'Tom Hendricks', 'Co-owner, Hendricks Rooter & Repair', '' ),
		array( 'Communication was easy throughout. Clear updates, no jargon, and they were upfront about what the automation can and can\'t do. I appreciated that.', 'Elena Rossi', 'Director, Rossi Property Care', '' ),
	);
}
$takeaways = array(
	'Daniel Brooks'  => 'Monday voicemail pile, gone',
	'Priya Nair'     => 'Callers didn\'t hang up',
	'Marcus Webb'    => 'One workflow in about 2 weeks',
	'Sarah Whitlock' => 'Built around how they work',
	'Tom Hendricks'  => 'Paid for itself in month one',
	'Elena Rossi'    => 'Clear updates, no jargon',
);
$avatar_tones = array( 'linear-gradient(135deg,#d66b5d,#e7a954)', 'linear-gradient(135deg,#74c1d9,#2f8fb0)', 'linear-gradient(135deg,#e7a954,#d66b5d)', 'linear-gradient(135deg,#052a3c,#2f8fb0)', 'linear-gradient(135deg,#d66b5d,#994439)' );
$initials = function ( $name ) {
	$parts = preg_split( '/\s+/', trim( $name ) );
	$out   = '';
	foreach ( array_slice( $parts, 0, 2 ) as $part ) {
		$out .= function_exists( 'mb_substr' ) ? mb_strtoupper( mb_substr( $part, 0, 1 ) ) : strtoupper( substr( $part, 0, 1 ) );
	}
	return $out;
};

get_header();
?>

	<main id="top" tabindex="-1">
		<section class="hero">
			<div class="orb orb-one"></div>
			<div class="orb orb-two"></div>
			<div class="container hero-inner" data-reveal>
				<p class="eyebrow">YOUR PARTNER IN SMARTER WORK</p>
				<h1>AI Automation <span class="grad">Agency</span></h1>
				<p class="hero-stack">n8n&nbsp; + &nbsp;AI Agents&nbsp; + &nbsp;CRM&nbsp; + &nbsp;Voice Agents</p>
				<p class="hero-copy">Connect your tools, automate repetitive work and turn everyday customer interactions into connected workflows.</p>
				<div class="button-row">
					<a class="button" href="<?php echo esc_url( ranstech_booking_url() ); ?>">Book a Meeting</a>
					<a class="button button-dark" href="#services">Explore Our Services</a>
				</div>
				<ul class="hero-proof">
					<li>Since 2020</li>
					<li>50+ AI agents delivered</li>
					<li>Automation with people in control</li>
				</ul>
				<p class="micro-title">CONNECTED SYSTEMS. LESS MANUAL WORK.</p>
				<div class="system-flow">
					<?php foreach ( $flow_items as $i => $item ) : ?>
						<div class="flow-item">
							<span>0<?php echo (int) ( $i + 1 ); ?> / <?php echo esc_html( $flow_labels[ $i ] ); ?></span>
							<strong><?php echo esc_html( $item ); ?></strong>
						</div>
					<?php endforeach; ?>
				</div>
				<p class="hero-footnote">Purpose-built automations, with people in control.</p>
			</div>
		</section>

		<section class="value-strip">
			<div class="container">
				<?php foreach ( $value_items as $i => $item ) : ?>
					<div>
						<span>0<?php echo (int) ( $i + 1 ); ?></span>
						<strong><?php echo esc_html( $item ); ?></strong>
					</div>
				<?php endforeach; ?>
			</div>
		</section>

		<section class="section services" id="services">
			<div class="container" data-reveal>
				<div class="section-heading centered">
					<p class="eyebrow">01 / OUR CORE SERVICES</p>
					<h2>Four capabilities. One connected business.</h2>
					<p>From the first task to the final handoff, we build the connections that keep work moving.</p>
				</div>
				<div class="service-grid">
					<?php foreach ( $services as $s ) : ?>
						<article class="service-card" style="border-color: <?php echo esc_attr( $s[3] ); ?>">
							<i style="background: <?php echo esc_attr( $s[3] ); ?>"></i>
							<h3><?php echo esc_html( $s[0] ); ?></h3>
							<strong><?php echo esc_html( $s[1] ); ?></strong>
							<p><?php echo esc_html( $s[2] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="section process" id="process">
			<div class="container split" data-reveal>
				<div>
					<p class="eyebrow">02 / HOW WE WORK</p>
					<h2>Built around your work.<br>Connected from day one.</h2>
					<p class="section-copy">We bring your tools, data and customer touchpoints together with a workflow designed around your business.</p>
					<ol class="steps">
						<li>
							<span>1</span>
							<div>
								<strong>Discover the right opportunity</strong>
								<p>We map your repetitive tasks, existing tools and the outcomes you need.</p>
							</div>
						</li>
						<li>
							<span>2</span>
							<div>
								<strong>Build your connected system</strong>
								<p>We configure the right mix of n8n, AI agents, CRM and voice automation.</p>
							</div>
						</li>
						<li>
							<span>3</span>
							<div>
								<strong>Test, launch and maintain</strong>
								<p>We test together, define human handoffs and maintain your setup.</p>
							</div>
						</li>
					</ol>
				</div>
				<div class="workflow-card">
					<p>EXAMPLE / A CONNECTED CUSTOMER JOURNEY</p>
					<?php foreach ( $journey as $i => $step ) : ?>
						<div class="workflow-step<?php echo 2 === $i ? ' light' : ''; ?>">
							<span><?php echo esc_html( $step[0] ); ?></span>
							<div>
								<strong><?php echo esc_html( $step[1] ); ?></strong>
								<p><?php echo esc_html( $step[2] ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="section voice-section" id="voice">
			<div class="container voice-intro-grid" data-reveal>
				<div>
					<p class="eyebrow">03 / SPECIALIZED SOLUTION: VOICE AGENTS</p>
					<h2>AI Receptionist for Plumbing Companies.</h2>
					<h3>On the job? We’re on the phone.</h3>
					<p class="section-copy">Answer calls, qualify plumbing leads and capture booking requests, even when your hands are full.</p>
					<a class="button" href="#contact">Explore a Plumbing AI Demo</a>
				</div>
				<div class="voice-card" data-voice-card>
					<div class="voice-topline">
						<span>LIVE DEMO / AI VOICE AGENT</span>
						<span class="status"><i></i> <span data-voice-status>Ready now</span></span>
					</div>
					<?php if ( $voice_clips ) : ?>
						<p class="demo-note" style="margin-top:10px"><span class="voice-badge"><i></i> Real recorded voice</span></p>
					<?php endif; ?>
					<div class="voice-persona">
						<div class="avatar" aria-hidden="true"><span>A</span></div>
						<div>
							<strong>Ava</strong>
							<small>AI receptionist<span class="rt-sep" aria-hidden="true"></span>RansTech Plumbing</small>
						</div>
						<span class="voice-timer" aria-hidden="true"><b data-voice-time>0:00</b> / call</span>
					</div>
					<h3>Hear your AI receptionist.</h3>
					<p class="voice-intro">A real-style call: Ava listens, shows she cares, guides the caller, books the visit and confirms by text.</p>
					<?php
					// The clip list drives the player; the single demo file and the device
					// voice remain as fallbacks for installs without assets/audio/.
					$voice_clip_json = $voice_clips ? wp_json_encode( wp_list_pluck( $voice_clips, 1 ) ) : '';
					?>
					<button class="voice-player" type="button" data-voice-player<?php echo $voice_audio ? ' data-audio="' . esc_url( $voice_audio ) . '"' : ''; ?><?php echo $voice_clip_json ? ' data-clips="' . esc_attr( $voice_clip_json ) . '"' : ''; ?> aria-pressed="false">
						<span class="play-icon" aria-hidden="true"></span>
						<span class="waveform" aria-hidden="true">
							<?php foreach ( $waveform as $i => $h ) : ?>
								<i style="height: <?php echo (int) $h; ?>px; animation-delay: <?php echo (int) ( $i * 45 ); ?>ms"></i>
							<?php endforeach; ?>
						</span>
						<span class="duration">Tap to listen</span>
					</button>
					<div class="voice-progress" aria-hidden="true"><i></i></div>
					<div class="chat" data-chat>
						<?php
						$line_index = 0;
						foreach ( $dialogue as $line ) :
							$tone = ranstech_voice_tones( $line[0], isset( $line[2] ) ? $line[2] : '' );
							$clip = ( $voice_clips && isset( $voice_clips[ $line_index ] ) ) ? $voice_clips[ $line_index ][1] : '';
							$line_index++;
							?>
							<div class="chat-line <?php echo esc_attr( $line[0] ); ?>" data-rate="<?php echo esc_attr( $tone[0] ); ?>" data-pitch="<?php echo esc_attr( $tone[1] ); ?>" data-pause="<?php echo (int) $tone[2]; ?>"<?php echo $clip ? ' data-clip="' . esc_url( $clip ) . '"' : ''; ?>>
								<small><?php echo 'ai' === $line[0] ? 'AVA<span class="rt-sep" aria-hidden="true"></span>AI RECEPTIONIST' : 'CALLER'; ?></small>
								<span class="chat-text"><?php echo esc_html( $line[1] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
					<ul class="voice-chips">
						<li>Guides the caller</li>
						<li>Captures address</li>
						<li>Flags urgency</li>
						<li>Books the visit</li>
						<li>Texts confirmation</li>
					</ul>
					<p class="demo-note">
						<?php
						if ( $voice_clips || $voice_audio ) {
							echo 'Real recorded call. Your final agent is voiced, named and scripted for your brand.';
						} else {
							echo 'Voice generated by your device. Your final agent uses a premium, natural voice customized to your brand.';
						}
						?>
					</p>
				</div>
			</div>
			<div class="container capability-wrap" data-reveal>
				<p class="micro-title">ONE SYSTEM. SIX CONNECTED CAPABILITIES.</p>
				<div class="capability-grid">
					<?php foreach ( $capabilities as $i => $c ) : ?>
						<article>
							<span>0<?php echo (int) ( $i + 1 ); ?> / <?php echo esc_html( strtoupper( $c[0] ) ); ?></span>
							<h3><?php echo esc_html( $c[1] ); ?></h3>
							<p><?php echo esc_html( $c[2] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="section benefits" id="benefits">
			<div class="container" data-reveal>
				<div class="benefit-heading">
					<div>
						<p class="eyebrow">04 / WHAT CHANGES FOR YOU</p>
						<h2>Automation that creates room to grow.</h2>
					</div>
					<p>Not technology for technology’s sake. Every workflow is designed to remove friction, improve response and give your team back valuable time.</p>
				</div>
				<div class="benefit-grid">
					<?php foreach ( $benefits as $b ) : ?>
						<article>
							<span><?php echo esc_html( $b[0] ); ?></span>
							<h3><?php echo esc_html( $b[1] ); ?></h3>
							<p><?php echo esc_html( $b[2] ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<section class="section testimonials" id="testimonials">
			<div class="t-glow t-glow--a" aria-hidden="true"></div>
			<div class="t-glow t-glow--b" aria-hidden="true"></div>
			<div class="container" data-reveal>
				<div class="t-head">
					<p class="t-kicker"><?php echo $rt_testimonials_are_placeholders ? '05 / WHAT A CLIENT CONVERSATION SOUNDS LIKE' : '05 / WHAT CLIENTS SAY'; ?></p>
					<h2><?php echo $rt_testimonials_are_placeholders ? 'The call they wish they had. <span class="grad">From the owner\'s side.</span>' : 'Real calls. <span class="grad">Real relief.</span>'; ?></h2>
					<p class="t-sub">Here&rsquo;s how it feels from the other side of the phone, in our clients&rsquo; own words.</p>
					<ul class="t-proof">
						<li><span><strong><span data-count="50">50</span>+</strong> AI agents delivered</span></li>
						<li><span><strong>Since 2020</strong> building for clients worldwide</span></li>
						<li><span><strong>People in control</strong> of every customer conversation</span></li>
					</ul>
				</div>

				<?php if ( $rt_testimonials_are_placeholders ) : ?>
					<p class="t-disclaimer">
						<strong>Illustrative examples.</strong> The quotes below are written to show the kind of feedback we work for. They are not real client testimonials. Real reviews replace them here automatically as soon as they exist.
					</p>
				<?php endif; ?>

				<div class="t-slider" data-t-slider aria-roledescription="carousel" aria-label="Client reviews">
					<div class="t-viewport" data-t-viewport tabindex="0">
						<div class="t-track" data-t-track>
							<?php foreach ( $testimonials as $i => $t ) : ?>
								<figure class="t-slide" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $i + 1 ) . ' of ' . count( $testimonials ) ); ?>">
									<span class="t-slide__mark" aria-hidden="true">&ldquo;</span>
									<?php $chip = ! empty( $t[4] ) ? $t[4] : ( $takeaways[ $t[1] ] ?? '' ); ?>
									<?php if ( $chip ) : ?><p class="t-chip"><?php echo esc_html( $chip ); ?></p><?php endif; ?>
									<div class="t-stars" role="img" aria-label="5 out of 5 stars"><i></i><i></i><i></i><i></i><i></i></div>
									<blockquote><p><?php echo esc_html( $t[0] ); ?></p></blockquote>
									<?php if ( ! empty( $t[3] ) ) : ?>
										<p class="t-slide__moment"><span>THE MOMENT IT CLICKED</span><?php echo esc_html( $t[3] ); ?></p>
									<?php endif; ?>
									<figcaption>
										<?php
										$photo = ! empty( $t[5] ) ? $t[5] : '';
										if ( ! $photo ) {
											foreach ( array( 'jpg', 'jpeg', 'png', 'webp' ) as $ext ) {
												$rel = 'assets/images/clients/' . sanitize_title( $t[1] ) . '.' . $ext;
												if ( file_exists( get_theme_file_path( $rel ) ) ) { $photo = get_theme_file_uri( $rel ); break; }
											}
										}
										?>
										<?php if ( $photo ) : ?>
											<span class="t-avatar t-avatar--photo"><img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( $t[1] ); ?>" width="50" height="50" loading="lazy" decoding="async"></span>
										<?php else : ?>
											<span class="t-avatar" style="background: <?php echo esc_attr( $avatar_tones[ $i % count( $avatar_tones ) ] ); ?>"><?php echo esc_html( $initials( $t[1] ) ); ?></span>
										<?php endif; ?>
										<span><strong><?php echo esc_html( $t[1] ); ?></strong><small><?php echo esc_html( $t[2] ); ?></small></span>
									</figcaption>
								</figure>
							<?php endforeach; ?>
						</div>
					</div>
					<div class="t-controls">
						<button type="button" class="t-arrow" data-t-prev aria-label="Previous review"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M14.5 5.5 8 12l6.5 6.5"/></svg></button>
						<div class="t-dots" data-t-dots role="group" aria-label="Choose review"></div>
						<button type="button" class="t-arrow" data-t-next aria-label="Next review"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M9.5 5.5 16 12l-6.5 6.5"/></svg></button>
						<button type="button" class="t-pause" data-t-pause aria-pressed="false" aria-label="Pause auto-play"><span class="t-pause__glyph" aria-hidden="true"></span></button>
					</div>
					<div class="t-progress" aria-hidden="true"><i data-t-progress></i></div>
					<p class="t-meta"><span data-t-count aria-live="polite">1 / <?php echo (int) count( $testimonials ); ?></span><span class="t-hint" aria-hidden="true">Drag, swipe or use the arrow keys</span></p>
				</div>

				<div class="t-grid t-grid--cta">
					<div class="t-cta">
						<p class="t-cta__eyebrow">YOUR TURN</p>
						<h3>Ready to stop missing calls?</h3>
						<p>Book a quick call and we&rsquo;ll map the right automation for your business.</p>
						<a class="button button-dark" href="<?php echo esc_url( ranstech_booking_url() ); ?>">Book a Meeting</a>
					</div>
				</div>
			</div>

		</section>

		<section class="section pricing">
			<div class="container split pricing-grid" data-reveal>
				<div>
					<p class="eyebrow">06 / PLUMBING RECEPTIONIST PRICING</p>
					<h2>A specialized solution.<br>A clearly scoped price.</h2>
					<p class="section-copy">Pricing below is for the plumbing AI receptionist. Other automation projects are scoped separately.</p>
					<ul class="check-list">
						<li>Built specifically for plumbing companies</li>
						<li>Connected to your day-to-day workflow</li>
						<li>Clear scope before we get started</li>
					</ul>
				</div>
				<div class="price-card">
					<span>AI RECEPTIONIST FOR PLUMBING</span>
					<h3>$600 to $1,800</h3>
					<p>One-time initial setup</p>
					<hr>
					<h4>$150 to $300 <small>/ month</small></h4>
					<p>Ongoing maintenance</p>
					<strong>Voice agent<span class="rt-sep" aria-hidden="true"></span>Missed-call SMS<span class="rt-sep" aria-hidden="true"></span>Lead qualification<br>Booking requests<span class="rt-sep" aria-hidden="true"></span>CRM integration<span class="rt-sep" aria-hidden="true"></span>Follow-ups</strong>
					<a class="button" href="#contact">Book a Plumbing AI Demo</a>
					<small>Telephony and AI usage billed separately.</small>
				</div>
			</div>
		</section>

		<section class="section faq" id="faq">
			<div class="container faq-grid" data-reveal>
				<div>
					<p class="eyebrow">07 / FREQUENTLY ASKED QUESTIONS</p>
					<h2>Let’s make<br>things clearer.</h2>
					<p class="section-copy">A little clarity before we connect.</p>
				</div>
				<div class="faq-list">
					<?php foreach ( $faqs as $i => $faq ) : ?>
						<details<?php echo 0 === $i ? ' open' : ''; ?>>
							<summary><?php echo esc_html( $faq[0] ); ?><span class="fc-plus" aria-hidden="true"></span></summary>
							<p><?php echo esc_html( $faq[1] ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>

		<?php get_template_part( 'template-parts/cta-band' ); ?>

		<?php get_template_part( 'template-parts/contact-form' ); ?>
	</main>

<?php get_footer();
