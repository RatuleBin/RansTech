<?php
/**
 * Template Name: Tools
 *
 * The tools library at /tools/ (served by inc/tools.php's route, or by assigning
 * this template to a page called "Tools").
 *
 * A visitor can download anything published here with one click; the file comes
 * from the tool's GitHub release.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$tools = ranstech_tools();
// Published page only: a draft must not supply the hero copy of the live route.
$page  = function_exists( 'ranstech_tools_page' ) ? ranstech_tools_page() : get_page_by_path( 'tools' );

$eyebrow  = __( 'Tools', 'ranstech-digital' );
$headline = __( 'Free tools we build and use', 'ranstech-digital' );
$lede     = __( 'Small, focused utilities we made for our own work and released for anyone to use. Download, read the source, do what you like with them.', 'ranstech-digital' );

if ( $page && $page->post_content ) {
	list( $page_lede ) = ranstech_page_intro( $page->post_content );
	if ( $page->post_title ) {
		$headline = get_the_title( $page );
	}
	if ( '' !== $page_lede ) {
		$lede = $page_lede;
	}
}

$tool_count = count( $tools );
?>
<main id="top" class="tl-page" tabindex="-1">
	<section class="tl-hero">
		<div class="tl-hero__orb tl-hero__orb--one" aria-hidden="true"></div>
		<div class="tl-hero__orb tl-hero__orb--two" aria-hidden="true"></div>
		<div class="container">
			<div class="tl-hero__grid<?php echo $tool_count ? '' : ' tl-hero__grid--solo'; ?>">
				<div class="tl-hero__text">
					<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
					<h1 class="tl-hero__title"><?php echo esc_html( $headline ); ?></h1>
					<p class="tl-hero__lede"><?php echo esc_html( $lede ); ?></p>
					<p class="tl-hero__actions">
						<a class="button" href="#tools"><?php esc_html_e( 'Browse the tools', 'ranstech-digital' ); ?></a>
						<a class="tl-hero__link" href="<?php echo esc_url( ranstech_booking_url() ); ?>"><?php esc_html_e( 'Want one built for you?', 'ranstech-digital' ); ?></a>
					</p>
				</div>
				<?php if ( $tool_count ) : ?>
					<div class="tl-hero__stats">
						<div class="tl-hero__stat">
							<strong><?php echo esc_html( (string) $tool_count ); ?></strong>
							<span><?php echo esc_html( 1 === $tool_count ? 'tool, free to download' : 'tools, free to download' ); ?></span>
						</div>
						<div class="tl-hero__stat">
							<strong>MIT</strong>
							<span><?php esc_html_e( 'or the licence stated on each tool', 'ranstech-digital' ); ?></span>
						</div>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="tl-body" id="tools">
		<div class="container">
			<?php if ( ! $tools ) : ?>
				<div class="tl-empty" data-reveal>
					<h2><?php esc_html_e( 'The first tools are on their way', 'ranstech-digital' ); ?></h2>
					<p><?php esc_html_e( 'We publish a tool here once it is useful enough that we use it ourselves. Nothing half-finished gets listed.', 'ranstech-digital' ); ?></p>
					<a class="button" href="<?php echo esc_url( ranstech_booking_url() ); ?>"><?php esc_html_e( 'Book a Meeting', 'ranstech-digital' ); ?></a>
				</div>
			<?php else : ?>
				<div class="tl-grid">
					<?php foreach ( $tools as $tool ) : ?>
						<?php
						$post     = $tool['post'];
						$release  = $tool['release'];
						$is_ok    = ! is_wp_error( $release );
						$version  = $tool['version'] ? $tool['version'] : ( $is_ok && 'release' === $release['source'] ? $release['label'] : '' );
						$summary  = $post->post_excerpt ? $post->post_excerpt : wp_trim_words( wp_strip_all_tags( $post->post_content ), 32 );
						$thumb    = get_the_post_thumbnail_url( $post, 'medium_large' );
						?>
						<article class="tl-card" data-reveal>
							<?php if ( $thumb ) : ?>
								<a class="tl-card__media" href="<?php echo esc_url( $tool['url'] ); ?>" tabindex="-1" aria-hidden="true">
									<img src="<?php echo esc_url( $thumb ); ?>" alt="" loading="lazy" width="640" height="360">
								</a>
							<?php else : ?>
								<div class="tl-card__media tl-card__media--icon" aria-hidden="true">
									<span class="tl-card__glyph">&lt;/&gt;</span>
								</div>
							<?php endif; ?>

							<div class="tl-card__body">
								<div class="tl-card__meta">
									<?php if ( $version ) : ?>
										<span class="tl-pill tl-pill--version"><?php echo esc_html( $version ); ?></span>
									<?php endif; ?>
									<?php if ( $tool['license'] ) : ?>
										<span class="tl-pill"><?php echo esc_html( $tool['license'] ); ?></span>
									<?php endif; ?>
									<?php if ( $is_ok && $release['size'] ) : ?>
										<span class="tl-pill tl-pill--quiet"><?php echo esc_html( size_format( $release['size'] ) ); ?></span>
									<?php endif; ?>
								</div>

								<h2 class="tl-card__title">
									<a href="<?php echo esc_url( $tool['url'] ); ?>"><?php echo esc_html( get_the_title( $post ) ); ?></a>
								</h2>

								<?php if ( $summary ) : ?>
									<p class="tl-card__summary"><?php echo esc_html( $summary ); ?></p>
								<?php endif; ?>

								<div class="tl-card__actions">
									<?php if ( $is_ok ) : ?>
										<a class="button tl-download" href="<?php echo esc_url( $tool['url'] ); ?>" rel="nofollow">
											<span class="tl-download__icon" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 4v10m0 0 4-4m-4 4-4-4M5 19h14"/></svg></span>
											<?php esc_html_e( 'Download', 'ranstech-digital' ); ?>
										</a>
									<?php else : ?>
										<span class="tl-unavailable" title="<?php echo esc_attr( $release->get_error_message() ); ?>">
											<?php esc_html_e( 'Temporarily unavailable', 'ranstech-digital' ); ?>
										</span>
									<?php endif; ?>

									<?php if ( $is_ok ) : ?>
										<a class="tl-source" href="<?php echo esc_url( 'https://github.com/' . $release['repo'] ); ?>" rel="noopener nofollow" target="_blank">
											<?php esc_html_e( 'View source', 'ranstech-digital' ); ?>
										</a>
									<?php endif; ?>
								</div>

								<?php if ( $tool['count'] ) : ?>
									<p class="tl-card__count">
										<?php
										printf(
											esc_html( _n( '%s download', '%s downloads', $tool['count'], 'ranstech-digital' ) ),
											esc_html( number_format_i18n( $tool['count'] ) )
										);
										?>
									</p>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>

				<p class="tl-note">
					<?php esc_html_e( 'Downloads are served from each project\'s GitHub release. If a link stops working, tell us and we will fix it.', 'ranstech-digital' ); ?>
				</p>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part( 'template-parts/cta-band' ); ?>
</main>
<?php get_footer(); ?>
