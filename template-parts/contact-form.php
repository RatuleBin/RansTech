<?php
/**
 * Contact section (#contact). Submissions go to admin-ajax.php (action rgp_submit):
 * saved under Leads, emailed to the team and forwarded to the n8n webhook if one is set.
 */
$email    = get_theme_mod( 'ranstech_contact_email', 'ratul@ranstechdigital.com' );
$whatsapp = ranstech_whatsapp_link( get_theme_mod( 'ranstech_whatsapp_url', 'https://wa.me/8801575115472' ) );
/*
 * The privacy page the site owner picked under Settings -> Privacy, not a
 * hard-coded slug: a site whose policy lives at /legal/privacy/ was linking to
 * a dead /privacy-policy/.
 */
$privacy  = function_exists( 'rgp_privacy_url' ) ? rgp_privacy_url() : '';
$options  = array(
	'AI Receptionist for Plumbing',
	'AI Voice Agent',
	'n8n Workflow Automation',
	'AI Agents',
	'CRM Automation',
	'White Label Web Development',
	'YouTube SEO',
	'Something else',
);

// Result after a submit without JavaScript.
$sent   = isset( $_GET['rgp_sent'] ) ? sanitize_key( wp_unslash( $_GET['rgp_sent'] ) ) : '';
$status = '';
$class  = '';
if ( '1' === $sent || '0' === $sent ) {
	// $_GET is already URL-decoded by PHP; decoding again would mangle % and + characters.
	$status = isset( $_GET['rgp_msg'] ) ? sanitize_text_field( wp_unslash( $_GET['rgp_msg'] ) ) : '';
	$class  = '1' === $sent ? ' ok is-ok' : ' err is-err';
}
?>
<section id="contact" class="rt-contact">
	<div class="container">
		<div class="rt-contact__shell">
			<aside class="rt-contact__aside">
				<p class="rt-contact__eyebrow">LET’S TALK</p>
				<h2>Tell us what you’d like to automate.</h2>
				<p class="rt-contact__lead">Share a few details and we’ll come back with the right next step. Prefer to talk it through? Choose whatever is easiest:</p>
				<ul class="rt-contact__methods">
					<li>
						<a href="<?php echo esc_url( ranstech_booking_url() ); ?>">
							<span class="rt-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M7 3v3m10-3v3M4 9h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/></svg></span>
							<span><strong>Book a meeting</strong><small>Pick a time that suits you</small></span>
						</a>
					</li>
					<li>
						<?php if ( $whatsapp ) : ?>
						<a href="<?php echo esc_url( $whatsapp ); ?>" target="_blank" rel="noopener">
							<span class="rt-ico rt-ico--wa" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 21.785a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884M20.464 3.488A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg></span>
							<span><strong>WhatsApp</strong><small>Message us directly</small></span>
						</a>
						<?php endif; ?>
					</li>
					<li>
						<a href="<?php echo esc_url( 'mailto:' . $email ); ?>">
							<span class="rt-ico" aria-hidden="true"><svg viewBox="0 0 24 24"><path fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1zm0 1l8 6 8-6"/></svg></span>
							<span><strong>Email</strong><small><?php echo esc_html( $email ); ?></small></span>
						</a>
					</li>
				</ul>
			</aside>

			<form id="rt-contact-form" class="rgp-form rt-contact__form" data-type="contact" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>" novalidate>
				<h3>Send us a message</h3>
				<input type="hidden" name="action" value="rgp_submit">
				<input type="hidden" name="form_type" value="contact">
				<div class="rt-hp rgp-hp" aria-hidden="true"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
				<div class="rt-row">
					<label><span>Name *</span><input type="text" name="name" required autocomplete="name" placeholder="Your name"></label>
					<label><span>Email *</span><input type="email" name="email" required autocomplete="email" placeholder="you@company.com"></label>
				</div>
				<div class="rt-row">
					<label><span>Phone (optional)</span><input type="tel" name="phone" autocomplete="tel" placeholder="+1 555 000 0000"></label>
					<label><span>I’m interested in</span>
						<select name="service">
							<?php foreach ( $options as $o ) : ?>
								<option value="<?php echo esc_attr( $o ); ?>"><?php echo esc_html( $o ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
				</div>
				<label><span>How can we help? *</span><textarea name="message" rows="5" required placeholder="Tell us a little about your business and what you’d like to automate."></textarea></label>
				<button type="submit" class="rt-btn">Send message <span aria-hidden="true">&rarr;</span></button>
				<p class="rgp-status rt-status<?php echo esc_attr( $class ); ?>" role="status" aria-live="polite"><?php echo esc_html( $status ); ?></p>
				<p class="rt-fineprint">We only use your details to reply to your enquiry.<?php if ( $privacy ) : ?> See our <a href="<?php echo esc_url( $privacy ); ?>">Privacy Policy</a>.<?php endif; ?></p>
			</form>
		</div>
	</div>
</section>
