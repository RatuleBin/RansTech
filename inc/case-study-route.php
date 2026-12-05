<?php
/**
 * Serves the case studies page at /case-studies/ and /case-study/ .
 *
 * Why both spellings: the page in wp-admin is usually called "Case Study", so
 * WordPress gives it the slug "case-study" (singular). The theme's own route is
 * "case-studies". Requiring one exact spelling meant the modern layout appeared
 * at one URL and a plain page at the other, which is confusing to edit and to
 * link to. Both are now routed to the same template.
 *
 * The theme template is used whenever the request is for either slug, even if a
 * real page exists, so the page's own title and body copy are shown inside the
 * modern layout instead of the layout being skipped.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Slugs that should render the case studies page, in canonical order.
 *
 * @return array
 */
function ranstech_case_study_slugs() {
	return array( 'case-studies', 'case-study' );
}

/**
 * The first path segment of the current request, lowercased.
 *
 * Handles subdirectory installs (example.com/site/case-studies/) and any
 * trailing slash, so the check works before rewrite rules are flushed.
 *
 * @return string
 */
function ranstech_current_path_slug() {
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );

	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path, $home . '/' ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}

	return strtolower( $path );
}

/**
 * Is this request for the case studies page?
 *
 * @return bool
 */
function ranstech_is_case_studies_request() {
	if ( is_admin() || is_feed() || is_robots() || is_trackback() ) {
		return false;
	}

	$slug = ranstech_current_path_slug();

	// Only a top-level page: /case-studies/ or /case-study/, never a child page.
	return in_array( $slug, ranstech_case_study_slugs(), true );
}

/**
 * Does a real page use one of the case study slugs?
 *
 * @return WP_Post|null
 */
function ranstech_case_studies_page() {
	foreach ( ranstech_case_study_slugs() as $slug ) {
		$page = get_page_by_path( $slug );
		if ( $page ) {
			return $page;
		}
	}
	return null;
}

/**
 * Is the current request showing the case studies layout?
 *
 * Used by the asset loader, so it covers the routed URL and a page that was
 * assigned the "Case Studies" template from the page editor.
 *
 * @return bool
 */
function ranstech_is_case_studies_view() {
	if ( ranstech_is_case_studies_request() ) {
		return true;
	}
	if ( is_page_template( 'page-case-studies.php' ) ) {
		return true;
	}
	return is_page( ranstech_case_study_slugs() );
}

/* Register the rewrite rule so the route survives a permalink refresh. */
add_action( 'init', function () {
	add_rewrite_rule( '^case-stud(y|ies)/?$', 'index.php?ranstech_case_studies=1', 'top' );
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'ranstech_case_studies';
	return $vars;
} );

/**
 * Render the case studies template for the routed URL.
 *
 * Deliberately does not test is_404(): core may already have flagged this URL as
 * a 404 when the rewrite rule has not been flushed yet, and that is exactly the
 * case the path check is here to rescue.
 *
 * A real page with either slug is left to WordPress so its title, content and
 * admin bar keep working — but it is rendered by page-case-studies.php, which
 * WordPress picks up automatically for the "case-study" / "case-studies" page
 * slug, and which page.php also hands over to (see page.php).
 */
add_action( 'template_redirect', function () {
	if ( ! get_query_var( 'ranstech_case_studies' ) && ! ranstech_is_case_studies_request() ) {
		return;
	}

	if ( ranstech_case_studies_page() ) {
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
