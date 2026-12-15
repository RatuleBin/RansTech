<?php
/**
 * Site header.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#top"><?php esc_html_e( 'Skip to content', 'ranstech-digital' ); ?></a>
<div class="site-shell">
	<header class="header">
		<a href="<?php echo esc_url( home_url( '/#top' ) ); ?>" aria-label="<?php esc_attr_e( 'RansTech Digital home', 'ranstech-digital' ); ?>">
			<img src="<?php echo esc_url( ranstech_logo_url() ); ?>" alt="RansTech Digital" width="212" height="52">
		</a>
		<nav id="site-nav" aria-label="<?php esc_attr_e( 'Main navigation', 'ranstech-digital' ); ?>">
			<?php
			/*
			 * The case studies page can live at either slug (and may be a real page
			 * or the theme route), so its aria-current state is worked out from the
			 * query rather than by comparing the URL string.
			 */
			// Also current on one case study's own page (/case-study/{slug}/).
			$rt_on_cases = ( function_exists( 'ranstech_is_case_studies_view' ) && ranstech_is_case_studies_view() )
				|| ( function_exists( 'ranstech_is_case_study_single' ) && ranstech_is_case_study_single() );
			$rt_on_tools = function_exists( 'ranstech_is_tools_view' ) && ranstech_is_tools_view();
			?>
			<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"<?php echo is_page( 'about' ) ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'About', 'ranstech-digital' ); ?></a>
			<a href="<?php echo esc_url( ranstech_anchor( 'services' ) ); ?>"><?php esc_html_e( 'Services', 'ranstech-digital' ); ?></a>
			<a href="<?php echo esc_url( ranstech_anchor( 'voice' ) ); ?>"><?php esc_html_e( 'Voice AI', 'ranstech-digital' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/case-studies/' ) ); ?>"<?php echo $rt_on_cases ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Case Studies', 'ranstech-digital' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/tools/' ) ); ?>"<?php echo $rt_on_tools ? ' aria-current="page"' : ''; ?>><?php esc_html_e( 'Tools', 'ranstech-digital' ); ?></a>
			<a href="<?php echo esc_url( ranstech_anchor( 'faq' ) ); ?>"><?php esc_html_e( 'FAQs', 'ranstech-digital' ); ?></a>
		</nav>
		<a class="button" href="<?php echo esc_url( ranstech_booking_url() ); ?>"><?php esc_html_e( 'Book a Meeting', 'ranstech-digital' ); ?></a>
		<button class="menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Open menu', 'ranstech-digital' ); ?>" data-label-open="<?php esc_attr_e( 'Open menu', 'ranstech-digital' ); ?>" data-label-close="<?php esc_attr_e( 'Close menu', 'ranstech-digital' ); ?>" aria-expanded="false" aria-controls="site-nav"><span></span><span></span><span></span></button>
	</header>
