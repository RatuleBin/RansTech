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
 * Does a published page use one of the case study slugs?
 *
 * Only a published page counts. get_page_by_path() ignores post status, so a
 * draft or a trashed page called "Case Studies" used to win here and pushed the
 * route aside, even though WordPress would never serve that page to a visitor.
 * The route is the right answer in that case; it is the page that is not ready.
 *
 * @return WP_Post|null
 */
function ranstech_case_studies_page() {
	foreach ( ranstech_case_study_slugs() as $slug ) {
		$page = get_page_by_path( $slug, OBJECT, 'page' );
		if ( $page && 'publish' === $page->post_status ) {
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

/* Register the rewrite rules so the routes survive a permalink refresh. */
add_action( 'init', function () {
	// One case study: /case-study/{slug}/ (either spelling of the first segment).
	add_rewrite_rule( '^case-stud(y|ies)/([^/]+)/?$', 'index.php?ranstech_case_study=$matches[2]', 'top' );
	// The list: /case-studies/ .
	add_rewrite_rule( '^case-stud(y|ies)/?$', 'index.php?ranstech_case_studies=1', 'top' );
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'ranstech_case_studies';
	$vars[] = 'ranstech_case_study';
	return $vars;
} );

/**
 * Let a real page win over the theme's own route.
 *
 * The rewrite rule above is added "top", so it is matched before the page rule
 * that WordPress generated for the same slug. The route then stepped aside for
 * the page ("a real page is left to WordPress"), but by that point WordPress had
 * already resolved the request to a query var it does not know, so nothing
 * matched and the visitor got the front page instead of the page.
 *
 * Re-pointing the query at the page here means a published page keeps its own
 * title, content, admin bar and template, exactly as intended.
 */
add_filter( 'request', function ( $query_vars ) {
	if ( empty( $query_vars['ranstech_case_studies'] ) ) {
		return $query_vars;
	}
	$page = ranstech_case_studies_page();
	if ( ! $page ) {
		return $query_vars;
	}
	return array( 'page_id' => (int) $page->ID );
} );

/**
 * The case study slug in a /case-study/{slug}/ request, whatever produced it.
 *
 * The rewrite rule above gives the query var once permalinks have been
 * refreshed. Reading the path as well means a fresh theme update works before
 * anyone visits Settings -> Permalinks, exactly like the archive route.
 *
 * @return string Slug, or '' when the request is not for one case study.
 */
function ranstech_case_study_single_slug() {
	$path = ranstech_current_path_slug();
	if ( ! preg_match( '#^case-stud(?:y|ies)/([^/]+)$#', $path, $m ) ) {
		return '';
	}
	return sanitize_title( rawurldecode( $m[1] ) );
}

/**
 * Serve /case-study/{slug}/ as a normal single post.
 *
 * The case study post type is not publicly queryable on its own (its permalinks
 * would be /rgp_case_study/{slug}/ and it would leak into menus, search and
 * feeds), so the request is re-pointed at a single entry here. Everything after
 * this point — is_singular(), the document title, the canonical URL, body
 * classes, the SEO description and single-rgp_case_study.php — then behaves the
 * way WordPress expects.
 *
 * An unknown or unpublished slug produces a query with no results, which is a
 * 404. That is the point: /case-studies/ must never quietly serve an empty
 * single page.
 */
add_filter( 'request', function ( $query_vars ) {
	$slug = '';
	if ( isset( $query_vars['ranstech_case_study'] ) && is_string( $query_vars['ranstech_case_study'] ) && '' !== $query_vars['ranstech_case_study'] ) {
		$slug = sanitize_title( $query_vars['ranstech_case_study'] );
	} else {
		$slug = ranstech_case_study_single_slug();
	}
	if ( '' === $slug ) {
		return $query_vars;
	}

	// Keep the vars WordPress uses to preview and feed a single post.
	$keep = array();
	foreach ( array( 'preview', 'preview_id', 'preview_nonce', 'feed' ) as $key ) {
		if ( isset( $query_vars[ $key ] ) ) {
			$keep[ $key ] = $query_vars[ $key ];
		}
	}

	return array_merge(
		$keep,
		array(
			'post_type' => 'rgp_case_study',
			'name'      => $slug,
		)
	);
}, 9 );

/**
 * Is the current request one case study?
 *
 * @return bool
 */
function ranstech_is_case_study_single() {
	return is_singular( 'rgp_case_study' );
}

/*
 * get_permalink() for a case study has to return the URL the theme serves, or
 * the canonical tag, og:url and every share link would point at
 * /rgp_case_study/{slug}/ (a 404).
 */
add_filter( 'post_type_link', function ( $url, $post = null ) {
	if ( $post instanceof WP_Post && 'rgp_case_study' === $post->post_type && '' !== (string) $post->post_name ) {
		return ranstech_case_study_url( $post->post_name );
	}
	return $url;
}, 10, 2 );

/**
 * Render the case studies template for the routed URL.
 *
 * Deliberately does not test is_404(): core may already have flagged this URL as
 * a 404 when the rewrite rule has not been flushed yet, and that is exactly the
 * case the path check is here to rescue.
 *
 * A published page with either slug is left to WordPress by the request filter
 * above, so its title, content and admin bar keep working. It is still rendered
 * with the modern layout: WordPress picks up page-case-studies.php for the
 * "case-studies" slug on its own, and page.php hands the "case-study" slug over
 * to it (see page.php).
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
