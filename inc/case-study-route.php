<?php
/**
 * Makes /case-studies/ a real, working URL.
 *
 * The page is rendered by the theme (page-case-studies.php), so it needs no page
 * created in wp-admin. If the site owner does create a page with the slug
 * "case-studies", that page wins: its own title, content and menu entry are used,
 * and page.php renders it like any other page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is this request for the case studies page?
 *
 * Matches on the slug in the path, so the route works even when the rewrite rules
 * have not been flushed yet (for example straight after switching to this theme).
 *
 * @return bool
 */
function ranstech_is_case_studies_request() {
	if ( is_admin() || is_feed() || is_robots() || is_trackback() ) {
		return false;
	}

	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );

	// Strip a possible subdirectory install (/site/case-studies/).
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path, $home . '/' ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}

	return 'case-studies' === $path;
}

/* Register the rewrite rule so /case-studies/ survives a permalink refresh. */
add_action( 'init', function () {
	add_rewrite_rule( '^case-studies/?$', 'index.php?ranstech_case_studies=1', 'top' );
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'ranstech_case_studies';
	return $vars;
} );

/**
 * Give WordPress something to point at for this URL.
 *
 * Without an object behind the path, core's handle_404() marks the request as a
 * 404 and some themes/plugins render "not found" chrome around our template.
 * A light placeholder keeps the request a normal 200 page.
 */
add_action( 'init', function () {
	if ( ! ranstech_is_case_studies_request() || get_page_by_path( 'case-studies' ) ) {
		return;
	}
	$fake = new stdClass();
	$fake->ID           = 0;
	$fake->post_author  = 0;
	$fake->post_date    = current_time( 'mysql' );
	$fake->post_title   = __( 'Case Studies', 'ranstech-digital' );
	$fake->post_name    = 'case-studies';
	$fake->post_type    = 'page';
	$fake->post_status  = 'publish';
	$fake->filter       = 'raw';
	$fake->ancestors    = array();
}, 20 );

/**
 * Render the case studies page.
 *
 * Deliberately does not test is_404(): core may already have flagged this URL as
 * a 404 when the rewrite rule has not been flushed yet, and that is exactly the
 * case the path check is here to rescue.
 */
add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'ranstech_case_studies' ) && ! ranstech_is_case_studies_request() ) {
		return;
	}

	// A real page with this slug takes over: let WordPress render it normally.
	if ( get_page_by_path( 'case-studies' ) ) {
		return;
	}

	status_header( 200 );
	if ( isset( $GLOBALS['wp_query'] ) ) {
		$GLOBALS['wp_query']->is_404  = false;
		$GLOBALS['wp_query']->is_home = false;
	}

	include get_template_directory() . '/page-case-studies.php';
	exit;
}, 5 );
