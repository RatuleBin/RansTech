<?php
/**
 * Search form.
 *
 * Used by get_search_form() on the blog index, archives, search results and the
 * 404 page. The label is visible to screen readers and the button carries a
 * text label as well as the icon, so the form works with no CSS and no JS.
 *
 * @package ranstech-digital
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$rt_search_id = wp_unique_id( 'rt-search-' );
?>
<form role="search" method="get" class="rt-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="rt-search__label" for="<?php echo esc_attr( $rt_search_id ); ?>"><?php esc_html_e( 'Search the site', 'ranstech-digital' ); ?></label>
	<div class="rt-search__row">
		<input
			id="<?php echo esc_attr( $rt_search_id ); ?>"
			class="rt-search__input"
			type="search"
			name="s"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			placeholder="<?php esc_attr_e( 'Search articles, tools and case studies', 'ranstech-digital' ); ?>"
			autocomplete="off">
		<button class="rt-search__btn" type="submit">
			<span class="rt-search__btn-text"><?php esc_html_e( 'Search', 'ranstech-digital' ); ?></span>
			<span aria-hidden="true">&rarr;</span>
		</button>
	</div>
</form>
