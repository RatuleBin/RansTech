<?php
/**
 * Template Name: YouTube SEO
 *
 * The YouTube SEO sub-service page at /youtube-seo/.
 *
 * Served by inc/youtube-seo.php's route, or by assigning this template to a
 * page. The page's own title and first paragraph become the hero headline and
 * lede when a published page exists; the rest of the layout is the theme's, so
 * the page cannot drift away from the rest of the site.
 *
 * The portfolio evidence comes from the PDF in Google Drive (see
 * ranstech_youtube_seo_portfolio_url()), and every claim on this page is one
 * that PDF or the audit itself can back up. Nothing here promises a ranking.
 *
 * @package ranstech-digital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$ys_page      = function_exists( 'ranstech_youtube_seo_page' ) ? ranstech_youtube_seo_page() : null;
$ys_portfolio = function_exists( 'ranstech_youtube_seo_portfolio_items' ) ? ranstech_youtube_seo_portfolio_items() : array();
$ys_faqs      = function_exists( 'ranstech_youtube_seo_faqs' ) ? ranstech_youtube_seo_faqs() : array();
$ys_pdf       = function_exists( 'ranstech_youtube_seo_portfolio_url' ) ? ranstech_youtube_seo_portfolio_url() : '';
$ys_embed     = function_exists( 'ranstech_youtube_seo_portfolio_embed' ) ? ranstech_youtube_seo_portfolio_embed() : '';
$ys_booking   = ranstech_booking_url();
$ys_email     = get_theme_mod( 'ranstech_contact_email', 'ratul@ranstechdigital.com' );
$ys_whatsapp  = ranstech_whatsapp_link( get_theme_mod( 'ranstech_whatsapp_url', 'https://wa.me/8801575115472' ) );

$ys_headline = __( 'YouTube SEO that gets your videos found and watched', 'ranstech-digital' );
$ys_lede     = __( 'Titles, tags, descriptions, thumbnails and the first thirty seconds decide whether YouTube shows your video, and whether anyone stays. We fix what YouTube reads, then promote the videos that earn it.', 'ranstech-digital' );

if ( $ys_page ) {
	// Published page only; a draft must not supply the copy of the live route.
	list( $ys_page_lede ) = ranstech_page_intro( $ys_page->post_content );
	if ( $ys_page->post_title ) {
		$ys_headline = get_the_title( $ys_page );
	}
	if ( '' !== $ys_page_lede ) {
		$ys_lede = $ys_page_lede;
	}
}

$ys_problems = array(
	array(
		'The title describes, it does not search',
		'A label like &ldquo;Episode 14: our new setup&rdquo; gives YouTube no query to match and the viewer no reason to click.',
	),
	array(
		'Tags are an afterthought',
		'The same tag block on every upload tells YouTube the channel is about everything, which reads as nothing.',
	),
	array(
		'The first thirty seconds leak viewers',
		'Retention is the one signal nobody can fake. If the intro warms up, the video stops being recommended, whatever the tags say.',
	),
	array(
		'The channel is not monetization-ready',
		'Watch hours, policy flags and reused content are checked before you can apply, and rejections are usually about something fixable.',
	),
);

$ys_changes = array(
	'A channel and video audit, scored against the checklist that reaches 90+ in our portfolio',
	'Keyword and topic research for YouTube search, not Google search, which ranks differently',
	'Titles, tags and descriptions written per video, with chapters that hold the click',
	'Thumbnail and packaging review: one idea, readable at 120 pixels',
	'Promotion through Shorts cut-downs and social video promotion',
	'YouTube Ads when organic reach needs a push, on a budget you set',
);

$ys_workflow = array(
	array( 'AUDIT', 'Every video scored', 'What is broken, in priority order, and whether your problem is discovery or retention.' ),
	array( 'FIX', 'Packaging rewritten', 'Titles, tags, descriptions, chapters, playlists and the channel page itself.' ),
	array( 'PROMOTE', 'A plan you can run', 'What to post, where, and which videos are worth paid reach.' ),
	array( 'MEASURE', 'A monthly report', 'Impressions, click-through and retention, plus what changed and what it did.' ),
);

$ys_steps = array(
	array( 'Audit first', 'We score the channel and its ten most-watched videos. You get the diagnosis in writing, even if you never hire us for the rest.' ),
	array( 'Fix what YouTube reads', 'Titles, tags, descriptions, chapters, playlists and the channel page, written per video by a person, not generated in bulk.' ),
	array( 'Earn the click', 'Thumbnails and the opening seconds, reviewed against the videos already working in your niche.' ),
	array( 'Measure, then repeat', 'A monthly report of impressions, click-through and retention, then the next round of work.' ),
);

$ys_engagements = array(
	array(
		'Channel audit',
		'Fixed scope, one-off',
		'The channel and its ten most-watched videos, scored and ranked: what is broken, what to fix first, and what we would leave alone. Yours to keep and act on.',
		'Book the audit',
		$ys_booking,
	),
	array(
		'Monthly YouTube SEO',
		'Month to month',
		'Packaging for every upload, playlist and channel-page upkeep, promotion planning and a monthly report. Worth it if you publish at least twice a month.',
		'Talk to us',
		'#book',
	),
	array(
		'Ads and promotion',
		'Campaign based',
		'YouTube Ads and social promotion for the videos that already hold attention, with targeting and budget agreed together before anything is spent.',
		'Talk to us',
		'#book',
	),
);

$ys_index = array(
	array( 'problem', 'The problem' ),
	array( 'what-we-do', 'What we change' ),
	array( 'how-it-works', 'How it works' ),
	array( 'portfolio', 'Portfolio' ),
	array( 'start', 'How to start' ),
	array( 'faq', 'Questions' ),
);
?>
<main id="top" class="ys-page" tabindex="-1">
	<section class="ys-hero">
		<div class="ys-hero__orb ys-hero__orb--one" aria-hidden="true"></div>
		<div class="ys-hero__orb ys-hero__orb--two" aria-hidden="true"></div>
		<div class="container">
			<p class="eyebrow"><?php esc_html_e( 'YOUTUBE SEO', 'ranstech-digital' ); ?></p>
			<h1 class="ys-hero__title"><?php echo esc_html( $ys_headline ); ?></h1>
			<p class="ys-hero__lede"><?php echo esc_html( $ys_lede ); ?></p>
			<p class="ys-hero__actions">
				<a class="button" href="<?php echo esc_url( $ys_booking ); ?>"><?php esc_html_e( 'Book a free channel audit', 'ranstech-digital' ); ?></a>
				<a class="ys-hero__link" href="#portfolio"><?php esc_html_e( 'See the portfolio', 'ranstech-digital' ); ?></a>
			</p>
			<ul class="ys-hero__facts">
				<li><?php esc_html_e( 'SEO score up to 90+', 'ranstech-digital' ); ?></li>
				<li><?php esc_html_e( 'Before and after growth', 'ranstech-digital' ); ?></li>
				<li><?php esc_html_e( 'Monetization support', 'ranstech-digital' ); ?></li>
				<li><?php esc_html_e( 'Ads and promotion', 'ranstech-digital' ); ?></li>
			</ul>
		</div>
	</section>

	<nav class="ys-index" aria-label="<?php esc_attr_e( 'On this page', 'ranstech-digital' ); ?>">
		<div class="container">
			<ul>
				<?php foreach ( $ys_index as $entry ) : ?>
					<li><a href="#<?php echo esc_attr( $entry[0] ); ?>"><?php echo esc_html( $entry[1] ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		</div>
	</nav>

	<section class="section ys-problems" id="problem">
		<div class="container" data-reveal>
			<div class="section-heading ys-heading">
				<p class="eyebrow ys-eyebrow"><span class="ys-eyebrow__num" aria-hidden="true">01</span><?php esc_html_e( 'The problem', 'ranstech-digital' ); ?></p>
				<h2><?php esc_html_e( 'Your video is fine. Its packaging is not.', 'ranstech-digital' ); ?></h2>
				<p><?php esc_html_e( 'Most of the time the video is not the problem. The title reads like a file name, the tags were copied from the last upload, and the first twenty seconds explain which channel you are watching. YouTube has nothing to rank and the viewer has nothing to click.', 'ranstech-digital' ); ?></p>
			</div>
			<div class="service-grid ys-grid-4">
				<?php foreach ( $ys_problems as $problem ) : ?>
					<article class="service-card ys-card">
						<h3><?php echo esc_html( $problem[0] ); ?></h3>
						<p><?php echo esc_html( $problem[1] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section ys-changes" id="what-we-do">
		<div class="container split" data-reveal>
			<div>
				<p class="eyebrow ys-eyebrow"><span class="ys-eyebrow__num" aria-hidden="true">02</span><?php esc_html_e( 'What we change', 'ranstech-digital' ); ?></p>
				<h2><?php esc_html_e( 'Six changes, in the order they matter.', 'ranstech-digital' ); ?></h2>
				<p class="section-copy"><?php esc_html_e( 'Every engagement starts with the audit, because that is what decides which of these you actually need. Nothing is done in bulk and nothing is done blind.', 'ranstech-digital' ); ?></p>
				<ol class="check-list ys-ranking">
					<?php foreach ( $ys_changes as $change ) : ?>
						<li><?php echo esc_html( $change ); ?></li>
					<?php endforeach; ?>
				</ol>
			</div>
			<div class="workflow-card">
				<p><?php esc_html_e( 'WHAT YOU GET', 'ranstech-digital' ); ?></p>
				<?php foreach ( $ys_workflow as $i => $row ) : ?>
					<div class="workflow-step<?php echo 1 === $i ? ' light' : ''; ?>">
						<span><?php echo esc_html( $row[0] ); ?></span>
						<div>
							<strong><?php echo esc_html( $row[1] ); ?></strong>
							<p><?php echo esc_html( $row[2] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section ys-process" id="how-it-works">
		<div class="container" data-reveal>
			<div class="section-heading ys-heading">
				<p class="eyebrow ys-eyebrow"><span class="ys-eyebrow__num" aria-hidden="true">03</span><?php esc_html_e( 'How it works', 'ranstech-digital' ); ?></p>
				<h2><?php esc_html_e( 'Find out what is broken. Then fix it in order.', 'ranstech-digital' ); ?></h2>
			</div>
			<ol class="steps ys-steps">
				<?php foreach ( $ys_steps as $i => $step ) : ?>
					<li>
						<span><?php echo esc_html( (string) ( $i + 1 ) ); ?></span>
						<div>
							<strong><?php echo esc_html( $step[0] ); ?></strong>
							<p><?php echo esc_html( $step[1] ); ?></p>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		</div>
	</section>

	<section class="section ys-portfolio" id="portfolio">
		<div class="container" data-reveal>
			<div class="section-heading ys-heading">
				<p class="eyebrow ys-eyebrow"><span class="ys-eyebrow__num" aria-hidden="true">04</span><?php esc_html_e( 'Portfolio', 'ranstech-digital' ); ?></p>
				<h2><?php esc_html_e( 'YouTube SEO, shown rather than claimed.', 'ranstech-digital' ); ?></h2>
				<p><?php esc_html_e( 'The portfolio is the original PDF we send to channel owners. The screenshots come from YouTube Studio, with the numbers as the channel showed them at the time.', 'ranstech-digital' ); ?></p>
			</div>

			<div class="ys-doc-grid">
				<?php if ( $ys_pdf ) : ?>
					<div class="ys-doc">
						<div class="ys-doc__head">
							<p class="ys-doc__kind"><span class="ys-doc__badge"><?php esc_html_e( 'PDF', 'ranstech-digital' ); ?></span><?php esc_html_e( 'YouTube SEO portfolio', 'ranstech-digital' ); ?></p>
							<p class="ys-doc__meta">
								<?php esc_html_e( 'Six proof areas', 'ranstech-digital' ); ?>
								<span class="rt-sep" aria-hidden="true"></span>
								<?php esc_html_e( 'About 7 MB', 'ranstech-digital' ); ?>
							</p>
						</div>

						<?php if ( $ys_embed ) : ?>
							<details class="ys-doc__preview">
								<summary>
									<span class="ys-doc__summary">
										<strong><?php esc_html_e( 'Preview the portfolio here', 'ranstech-digital' ); ?></strong>
										<span><?php esc_html_e( 'Opens the Google Drive viewer inside this panel, so you can read it without leaving the page.', 'ranstech-digital' ); ?></span>
									</span>
									<span class="fc-plus" aria-hidden="true"></span>
								</summary>
								<div class="ys-doc__frame">
									<iframe
										src="<?php echo esc_url( $ys_embed ); ?>"
										title="<?php esc_attr_e( 'YouTube SEO portfolio (PDF, Google Drive)', 'ranstech-digital' ); ?>"
										loading="lazy"
										referrerpolicy="no-referrer"
										allow="autoplay"
										allowfullscreen></iframe>
									<p class="ys-doc__fallback">
										<?php
										printf(
											/* translators: %s: link that opens the portfolio PDF in Google Drive. */
											esc_html__( 'If the viewer stays blank, the file is not allowing itself to be embedded. %s.', 'ranstech-digital' ),
											'<a href="' . esc_url( $ys_pdf ) . '" target="_blank" rel="noopener">' . esc_html__( 'Open it in Google Drive', 'ranstech-digital' ) . '</a>'
										);
										?>
									</p>
								</div>
							</details>
						<?php endif; ?>

						<div class="ys-doc__foot">
							<a class="button" href="<?php echo esc_url( $ys_pdf ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open in Google Drive', 'ranstech-digital' ); ?></a>
							<p class="ys-note"><?php esc_html_e( 'Opens in a new tab, where it can be zoomed or saved. On mobile data the 7 MB file is a slow download, so the preview above is usually the quicker read.', 'ranstech-digital' ); ?></p>
						</div>
					</div>
				<?php endif; ?>

				<?php if ( $ys_portfolio ) : ?>
					<div class="ys-doc__contents">
						<p class="ys-doc__label"><?php esc_html_e( 'What it covers', 'ranstech-digital' ); ?></p>
						<ol class="ys-toc">
							<?php foreach ( $ys_portfolio as $item ) : ?>
								<li>
									<strong><?php echo wp_kses_post( $item[0] ); ?></strong>
									<span><?php echo esc_html( $item[1] ); ?></span>
								</li>
							<?php endforeach; ?>
						</ol>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="section ys-start" id="start">
		<div class="container" data-reveal>
			<div class="section-heading ys-heading">
				<p class="eyebrow ys-eyebrow"><span class="ys-eyebrow__num" aria-hidden="true">05</span><?php esc_html_e( 'How to start', 'ranstech-digital' ); ?></p>
				<h2><?php esc_html_e( 'Start with the audit. Decide afterwards.', 'ranstech-digital' ); ?></h2>
				<p><?php esc_html_e( 'An audit is a real deliverable, not a sales call. If the fix is something your own team can do, we will say so.', 'ranstech-digital' ); ?></p>
			</div>
			<div class="service-grid ys-grid-3">
				<?php foreach ( $ys_engagements as $offer ) : ?>
					<article class="service-card ys-card ys-offer">
						<h3><?php echo wp_kses_post( $offer[0] ); ?></h3>
						<p class="ys-offer__basis"><?php echo esc_html( $offer[1] ); ?></p>
						<p><?php echo esc_html( $offer[2] ); ?></p>
						<a class="ys-offer__link" href="<?php echo esc_url( $offer[4] ); ?>"><?php echo esc_html( $offer[3] ); ?></a>
					</article>
				<?php endforeach; ?>
			</div>
			<p class="ys-note ys-note--center"><?php
				printf(
					/* translators: %s: link to the services section of the homepage. */
					esc_html__( 'Audits are fixed-scope; retainers are priced per channel after the audit, and we will not quote a monthly number before seeing the channel. Looking for something else? %s.', 'ranstech-digital' ),
					'<a href="' . esc_url( home_url( '/#services' ) ) . '">' . esc_html__( 'See all our services', 'ranstech-digital' ) . '</a>'
				);
			?></p>
		</div>
	</section>

	<?php if ( $ys_faqs ) : ?>
		<section class="section faq ys-faq" id="faq">
			<div class="container faq-grid" data-reveal>
				<div>
					<p class="eyebrow ys-eyebrow"><span class="ys-eyebrow__num" aria-hidden="true">06</span><?php esc_html_e( 'Questions', 'ranstech-digital' ); ?></p>
					<h2><?php esc_html_e( 'The answers we give on the first call.', 'ranstech-digital' ); ?></h2>
					<p class="section-copy"><?php esc_html_e( 'If yours is not here, ask it. We answer in writing before any invoice exists.', 'ranstech-digital' ); ?></p>
				</div>
				<div class="faq-list">
					<?php foreach ( $ys_faqs as $i => $faq ) : ?>
						<details<?php echo 0 === $i ? ' open' : ''; ?>>
							<summary><?php echo esc_html( $faq[0] ); ?><span class="fc-plus" aria-hidden="true"></span></summary>
							<p><?php echo esc_html( $faq[1] ); ?></p>
						</details>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<section class="ys-close" id="book">
		<div class="container">
			<div class="ys-close__panel" data-reveal>
				<p class="eyebrow"><?php esc_html_e( 'NEXT STEP', 'ranstech-digital' ); ?></p>
				<h2><?php esc_html_e( 'Start with the audit.', 'ranstech-digital' ); ?></h2>
				<p class="ys-close__copy"><?php esc_html_e( 'Send the channel and what you want to change. You get the diagnosis in writing, including the parts your own team could fix without us.', 'ranstech-digital' ); ?></p>
				<div class="ys-close__actions">
					<a class="button" href="<?php echo esc_url( $ys_booking ); ?>"><?php esc_html_e( 'Book a free channel audit', 'ranstech-digital' ); ?></a>
					<a class="ys-close__link" href="<?php echo esc_url( 'mailto:' . $ys_email ); ?>"><?php echo esc_html( $ys_email ); ?></a>
					<?php if ( $ys_whatsapp ) : ?>
						<a class="ys-close__link" href="<?php echo esc_url( $ys_whatsapp ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'WhatsApp', 'ranstech-digital' ); ?></a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
