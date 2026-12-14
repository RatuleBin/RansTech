<?php
/**
 * Sitemap: the pages this theme serves itself.
 *
 * /tools/, /case-studies/ and /youtube-seo/ are rendered by the theme from a
 * rewrite rule, not from a WordPress page, and case studies are a private post
 * type. None of them appear in WordPress's own sitemaps, so search engines only
 * found them by following links. This registers one extra provider
 * (/wp-sitemap-routes-1.xml) listing exactly those URLs.
 *
 * Nothing is invented here: every URL is one the theme will actually render,
 * and a case study is only listed when it is published and written.
 *
 * @package ranstech-digital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URLs the theme serves itself.
 *
 * @return array List of absolute URLs.
 */
function ranstech_theme_route_urls() {
	$urls = array();

	$urls[] = home_url( '/case-studies/' );
	$urls[] = home_url( '/tools/' );

	if ( function_exists( 'ranstech_youtube_seo_url' ) ) {
		$urls[] = ranstech_youtube_seo_url();
	}

	// Published case studies, which have their own /case-study/{slug}/ route.
	if ( function_exists( 'ranstech_case_studies' ) ) {
		foreach ( ranstech_case_studies( array( 'limit' => 200 ) ) as $study ) {
			$urls[] = home_url( '/case-study/' . $study['slug'] . '/' );
		}
	}

	return array_values( array_unique( array_filter( $urls ) ) );
}

if ( class_exists( 'WP_Sitemaps_Provider' ) ) {

	/**
	 * Provider for the theme's own routes.
	 */
	class RansTech_Sitemap_Routes extends WP_Sitemaps_Provider {

		/**
		 * Provider name, also the public part of the sitemap URL.
		 *
		 * @var string
		 */
		protected $name = 'routes';

		/**
		 * Object type label, used in filters only.
		 *
		 * @var string
		 */
		protected $object_type = 'route';

		/**
		 * URLs for one page of the sitemap.
		 *
		 * @param int    $page_num       Page number.
		 * @param string $object_subtype Unused; this provider has no subtypes.
		 * @return array
		 */
		public function get_url_list( $page_num, $object_subtype = '' ) {
			if ( 1 !== (int) $page_num ) {
				return array();
			}

			$entries = array();
			foreach ( ranstech_theme_route_urls() as $url ) {
				$entries[] = array( 'loc' => $url );
			}

			return $entries;
		}

		/**
		 * The list fits on one page.
		 *
		 * @param string $object_subtype Unused.
		 * @return int
		 */
		public function get_max_num_pages( $object_subtype = '' ) {
			return ranstech_theme_route_urls() ? 1 : 0;
		}
	}

	add_action( 'init', function () {
		if ( ! function_exists( 'wp_register_sitemap_provider' ) ) {
			return;
		}
		wp_register_sitemap_provider( 'routes', new RansTech_Sitemap_Routes() );
	}, 20 );
}
