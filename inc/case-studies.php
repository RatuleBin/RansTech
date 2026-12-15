<?php
/**
 * Case studies: data source and rendering.
 *
 * Case studies are "Case Studies" entries in wp-admin (post type rgp_case_study,
 * edited under Testimonials / Case Studies). There is no built-in demo set: if no
 * real project exists, the page shows its empty state and a link to book a call.
 *
 * Everything here is shared by page-case-studies.php and the [rgp_case_studies]
 * shortcode, so there is one description of a case study rather than two.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Service categories used for the filter chips on the case studies page.
 *
 * @return array slug => label
 */
function ranstech_case_study_cats() {
	return array(
		'voice' => 'AI Voice Agent',
		'n8n'   => 'n8n Automation',
		'crm'   => 'CRM Automation',
		'web'   => 'Web & White Label',
	);
}

/**
 * Render the block list of a case study.
 *
 * Headings keep their meaning but step down one level for a card, where the
 * title is already an h2. On the case study's own page the page title is the h1,
 * so the editor's <h2> stays an <h2> and the outline is h1 -> h2 -> h3.
 *
 * @param array  $blocks  Blocks from ranstech_case_study_blocks().
 * @param string $heading 'h3' for lists (default), 'h2' for a single page.
 * @return string HTML.
 */
function ranstech_render_case_study_blocks( $blocks, $heading = 'h3' ) {
	$html  = '';
	$i     = 0;
	$major = 'h2' === $heading ? 'h2' : 'h3';
	$minor = 'h2' === $heading ? 'h3' : 'h4';

	foreach ( (array) $blocks as $block ) {
		$type = isset( $block['type'] ) ? $block['type'] : 'p';
		$i++;

		if ( 'h2' === $type ) {
			$html .= '<' . $major . ' class="cs-body__h">' . esc_html( $block['text'] ) . '</' . $major . '>';
		} elseif ( 'h3' === $type ) {
			$html .= '<' . $minor . ' class="cs-body__h cs-body__h--minor">' . esc_html( $block['text'] ) . '</' . $minor . '>';
		} elseif ( 'ul' === $type || 'ol' === $type ) {
			$tag   = 'ul' === $type ? 'ul' : 'ol';
			$html .= '<' . $tag . ' class="cs-body__list">';
			foreach ( (array) $block['items'] as $item ) {
				$html .= '<li>' . esc_html( $item ) . '</li>';
			}
			$html .= '</' . $tag . '>';
		} elseif ( 'quote' === $type ) {
			$html .= '<blockquote class="cs-body__quote">' . esc_html( $block['text'] ) . '</blockquote>';
		} elseif ( 'image' === $type && ! empty( $block['src'] ) ) {
			/*
			 * A bare filename in the editor is resolved against the theme's image
			 * folder, so content can be written before the media library is set up.
			 *
			 * A path that already starts at the site root (/wp-content/uploads/…)
			 * is a media-library file, not a theme file: resolving it against
			 * assets/images/ produced a link to a directory that does not exist.
			 */
			$src = ranstech_case_media_url( $block['src'] );
			$alt = ! empty( $block['alt'] ) ? $block['alt'] : '';
			$html .= '<figure class="cs-figure"><img src="' . esc_url( $src ) . '" alt="' . esc_attr( $alt ) . '" loading="lazy"></figure>';
		} elseif ( 'p' === $type ) {
			$text = (string) $block['text'];
			// A lead paragraph is the first one that is short and comes early.
			$lead = ( $i <= 2 && strlen( $text ) < 220 );
			$html .= '<p' . ( $lead ? ' class="cs-body__lead"' : '' ) . '>' . esc_html( $text ) . '</p>';
		}
	}

	return $html;
}

/**
 * Resolve an image reference from a case study into a usable URL.
 *
 * Content written for this theme names a file in assets/images/ ("case.jpg"),
 * a media-library picture is stored as a full URL, and an older import saved
 * the theme path ("assets/images/case.jpg"). The bare and relative forms were
 * passed to esc_url() unchanged, and esc_url() reads "assets/images/case.jpg"
 * as a host, so the card and the page requested
 * http://assets/images/case.jpg and showed a broken image.
 *
 * @param string $src Raw value from post meta or an [img:] block.
 * @return string Absolute URL, or '' when there is nothing to show.
 */
function ranstech_case_media_url( $src ) {
	$src = trim( (string) $src );
	if ( '' === $src ) {
		return '';
	}
	if ( preg_match( '#^(https?:)?//#i', $src ) || 0 === strpos( $src, 'data:' ) ) {
		return $src;
	}
	$path = ltrim( $src, '/' );
	if ( '/' === substr( $src, 0, 1 ) ) {
		return home_url( '/' . $path );
	}
	if ( 0 === strpos( $path, 'assets/' ) ) {
		return get_theme_file_uri( $path );
	}
	return get_theme_file_uri( 'assets/images/' . $path );
}

/**
 * Pixel size of a theme image, so <img> can reserve the right box.
 *
 * @param string $url URL returned by ranstech_case_media_url().
 * @return array array( width, height ), or an empty array when unknown.
 */
function ranstech_case_media_size( $url ) {
	$base = get_theme_file_uri( 'assets/' );
	if ( 0 !== strpos( (string) $url, $base ) ) {
		return array();
	}
	$file = get_theme_file_path( 'assets/' . substr( $url, strlen( $base ) ) );
	if ( ! is_readable( $file ) ) {
		return array();
	}
	$size = @getimagesize( $file ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged -- a missing or odd file is not an error worth printing.
	return $size ? array( (int) $size[0], (int) $size[1] ) : array();
}

/**
 * The animated call replay.
 *
 * Plays the same recorded Ava clips the home page uses, one line at a time, so
 * a visitor hears the flow instead of reading a claim about it. Falls back to a
 * static transcript when the audio is not deployed, and never autoplays.
 *
 * @return string HTML.
 */
function ranstech_render_call_replay() {
	$script = function_exists( 'ranstech_voice_script' ) ? ranstech_voice_script() : array();
	$clips  = function_exists( 'ranstech_voice_demo_clips' ) ? ranstech_voice_demo_clips() : array();

	if ( ! $script ) {
		return '';
	}

	$lines = '';
	$data  = array();
	foreach ( $script as $index => $line ) {
		$who  = isset( $line[0] ) ? $line[0] : 'ai';
		$text = isset( $line[1] ) ? $line[1] : '';
		$clip = ( $clips && isset( $clips[ $index ][1 ] ) ) ? $clips[ $index ][1] : '';
		$data[] = array( 'clip' => $clip );
		$lines .= '<li class="cs-call__line cs-call__line--' . esc_attr( $who ) . '" data-line="' . (int) $index . '">'
			. '<span class="cs-call__who">' . ( 'ai' === $who ? 'AVA<span class="rt-sep" aria-hidden="true"></span>AI RECEPTIONIST' : 'CALLER' ) . '</span>'
			. '<span class="cs-call__text">' . esc_html( $text ) . '</span>'
			. '</li>';
	}

	$has_audio = (bool) $clips;
	$steps     = array(
		array( '01', 'Answers', 'Any hour, any day, before the second ring has finished.' ),
		array( '02', 'Checks urgency', 'A burst pipe is not the same call as a dripping tap.' ),
		array( '03', 'Takes the address', 'A real location, not "somewhere near the school".' ),
		array( '04', 'Takes the booking', 'Slot, callback number, what they think is wrong.' ),
		array( '05', 'Confirms by text', 'The caller is not left wondering if anyone heard.' ),
	);
	$steps_html = '';
	foreach ( $steps as $n => $step ) {
		$steps_html .= '<li class="cs-flow__step" data-step="' . (int) $n . '">'
			. '<span class="cs-flow__num">' . esc_html( $step[0] ) . '</span>'
			. '<strong>' . esc_html( $step[1] ) . '</strong>'
			. '<span class="cs-flow__note">' . esc_html( $step[2] ) . '</span>'
			. '</li>';
	}

	$html  = '<div class="cs-call" data-cs-call data-clips="' . esc_attr( wp_json_encode( $data ) ) . '" data-has-audio="' . ( $has_audio ? '1' : '0' ) . '">';
	$html .= '<div class="cs-call__head">';
	$html .= '<p class="cs-call__kicker">The call, as it happens</p>';
	$html .= '<h3 class="cs-call__title">Listen to the first five minutes</h3>';
	$html .= '<p class="cs-call__sub">'
		. ( $has_audio
			? 'Recorded from the demo line. Press play and the transcript follows the voice.'
			: 'The recorded demo is not deployed on this site, so the transcript below stands in for it.' )
		. '</p>';
	$html .= '</div>';

	$html .= '<div class="cs-call__stage">';
	$html .= '<div class="cs-call__phone" aria-hidden="true"><span class="cs-call__pulse"></span><span class="cs-call__avatar">A</span></div>';
	$html .= '<ol class="cs-call__lines" data-cs-lines>' . $lines . '</ol>';
	$html .= '</div>';

	$html .= '<div class="cs-call__controls">';
	$html .= '<button type="button" class="cs-call__play" data-cs-play>'
		. '<span class="cs-call__playicon" aria-hidden="true"></span>'
		. '<span data-cs-playlabel>' . ( $has_audio ? 'Play the call' : 'Read as a sequence' ) . '</span>'
		. '</button>';
	$html .= '<p class="cs-call__status" role="status" aria-live="polite" data-cs-status></p>';
	$html .= '</div>';

	$html .= '<ol class="cs-flow" data-cs-flow>' . $steps_html . '</ol>';
	$html .= '</div>';

	return $html;
}

/**
 * Render a small price table from "label|value" lines.
 *
 * A line without a "|" is a note, not a row: it used to render as a label with
 * an empty value cell, so "Prices exclude GST." looked like a broken row. Notes
 * now span the table instead. A line with "|" on both ends but nothing either
 * side is dropped entirely.
 *
 * @param string $text One "label|value" per line.
 * @return string HTML.
 */
function ranstech_render_pricing_from_text( $text ) {
	$rows = array();
	foreach ( preg_split( '/\R/', (string) $text ) as $line ) {
		$line = trim( $line );
		if ( '' === $line || '|' === $line ) {
			continue;
		}
		// Split once only: a price range may legitimately contain no bar, but a
		// value that does (e.g. "$150 | $300") must stay in the value cell.
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$label = $parts[0];
		$value = isset( $parts[1] ) ? $parts[1] : '';
		if ( '' === $label && '' === $value ) {
			continue;
		}
		$rows[] = array( $label, $value );
	}
	if ( ! $rows ) {
		return '';
	}

	$html = '<div class="cs-price"><table class="cs-price__table"><caption class="cs-price__caption">What it costs</caption><tbody>';
	foreach ( $rows as $row ) {
		list( $label, $value ) = $row;
		if ( '' !== $label && '' !== $value ) {
			$html .= '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . esc_html( $value ) . '</td></tr>';
		} elseif ( '' !== $value ) {
			// A value without a label still reads as a row of its own.
			$html .= '<tr><td class="cs-price__note" colspan="2">' . esc_html( $value ) . '</td></tr>';
		} else {
			// A line with no value is a note, not a price.
			$html .= '<tr><td class="cs-price__note" colspan="2">' . esc_html( $label ) . '</td></tr>';
		}
	}
	$html .= '</tbody></table></div>';
	return $html;
}

/**
 * Is this entry actually written, or just a title waiting for content?
 *
 * @param array $cs Case study row.
 * @return bool
 */
function ranstech_case_study_is_written( $cs ) {
	$body   = isset( $cs['body'] ) && is_array( $cs['body'] ) ? trim( implode( ' ', $cs['body'] ) ) : '';
	$detail = trim( (string) ( $cs['client'] ?? '' ) . (string) ( $cs['result'] ?? '' ) . (string) ( $cs['before'] ?? '' ) . (string) ( $cs['after'] ?? '' ) );
	return '' !== $body && '' !== $detail;
}

/**
 * Work out which service category a case study belongs to.
 *
 * Uses the explicit category when present, then falls back to the words in the
 * tools/title/sector, so real wp-admin entries get a chip without extra fields.
 *
 * @param array $cs Case study.
 * @return string Category slug, or '' when nothing matches.
 */
function ranstech_case_study_category( $cs ) {
	$cats = ranstech_case_study_cats();
	if ( ! empty( $cs['category'] ) && isset( $cats[ $cs['category'] ] ) ) {
		return $cs['category'];
	}

	$haystack = strtolower( trim(
		( isset( $cs['tools'] ) ? $cs['tools'] : '' ) . ' ' .
		( isset( $cs['title'] ) ? $cs['title'] : '' ) . ' ' .
		( isset( $cs['sector'] ) ? $cs['sector'] : '' )
	) );

	// Order matters: the most specific tool wins, and loose words are avoided so
	// "Website enquiries" is not filed under web builds.
	$order = array(
		'n8n'   => array( 'n8n', 'zapier', 'make.com', 'workflow' ),
		'voice' => array( 'voice', 'receptionist', 'phone agent', 'retell', 'vapi', 'twilio' ),
		'crm'   => array( 'crm', 'pipeline', 'hubspot', 'spreadsheet', 'gohighlevel' ),
		'web'   => array( 'wordpress', 'white-label', 'white label', 'website build', 'woocommerce' ),
	);
	foreach ( $order as $slug => $needles ) {
		foreach ( $needles as $needle ) {
			if ( false !== strpos( $haystack, $needle ) ) {
				return $slug;
			}
		}
	}
	return '';
}

/**
 * Public URL for one case study.
 *
 * The post type is not publicly queryable on its own — WordPress would build
 * /rgp_case_study/{slug}/ for it — so the theme routes single case studies
 * through /case-study/. This is the only place that URL is built, and
 * inc/case-study-route.php filters get_permalink() to match, so the canonical
 * tag, og:url and every share link agree with what the site actually serves.
 *
 * @param string $slug Post slug.
 * @return string URL, or '' when there is no slug.
 */
function ranstech_case_study_url( $slug ) {
	$slug = sanitize_title( (string) $slug );
	return '' === $slug ? '' : home_url( '/case-study/' . $slug . '/' );
}

/**
 * Normalise one case study post into the array the renderers use.
 *
 * Shared by the list and the single page, so a case study looks the same
 * wherever it appears.
 *
 * @param WP_Post $post Post object.
 * @return array
 */
function ranstech_case_study_entry( $post ) {
	/*
	 * Paragraphs are kept flat for read-time maths and the shortcode.
	 * Block comments are removed first: wp_strip_all_tags() leaves them behind,
	 * and they were being counted as words and printed as text.
	 */
	$plain = preg_replace( '/<!--.*?-->/s', '', (string) $post->post_content );
	$body  = preg_split( '/\R\s*\R/', trim( wp_strip_all_tags( $plain ) ) );
	$body  = array_values( array_filter( array_map( 'trim', (array) $body ), 'strlen' ) );

	$entry = array(
		'id'       => (int) $post->ID,
		'slug'     => (string) $post->post_name,
		'url'      => ranstech_case_study_url( $post->post_name ),
		// Rendered blocks: headings, lists, quotes and media survive editing.
		'blocks'   => ranstech_case_study_blocks( $post->post_content ),
		'hero'     => ranstech_case_media_url( get_post_meta( $post->ID, '_rgp_hero', true ) ),
		'callflow' => '1' === get_post_meta( $post->ID, '_rgp_callflow', true ),
		'pricing'  => (string) get_post_meta( $post->ID, '_rgp_pricing', true ),
		'title'    => get_the_title( $post ),
		'client'   => (string) get_post_meta( $post->ID, '_rgp_client', true ),
		'sector'   => '',
		'category' => '',
		'before'   => (string) get_post_meta( $post->ID, '_rgp_before', true ),
		'after'    => (string) get_post_meta( $post->ID, '_rgp_after', true ),
		'result'   => (string) get_post_meta( $post->ID, '_rgp_result', true ),
		'tools'    => (string) get_post_meta( $post->ID, '_rgp_tools', true ),
		'date'     => get_post_time( get_option( 'date_format' ), false, $post ),
		'date_iso' => get_post_time( 'c', true, $post ),
		// Metrics are optional on real entries; keep the panel consistent without them.
		'metrics'  => array(),
		'timeline' => '',
		'process'  => array(),
		'outcome'  => array(),
		'body'     => $body,
		// Only a real project written in wp-admin can claim verification.
		'verified' => '1' !== get_post_meta( $post->ID, '_rgp_demo', true ),
		'service'  => '1' === get_post_meta( $post->ID, '_rgp_walkthrough', true ),
	);

	$entry['category']   = ranstech_case_study_category( $entry );
	$entry['tools_list'] = array_values( array_filter( array_map( 'trim', explode( ',', $entry['tools'] ) ), 'strlen' ) );
	$entry['excerpt']    = ranstech_case_study_excerpt( $entry );
	$entry['read_time']  = ranstech_case_study_read_time( $entry );

	return $entry;
}

/**
 * The sentence a list card shows under its title.
 *
 * The first paragraph of the write-up, cut at a word boundary. A card is a
 * teaser: the whole story lives on the case study's own page.
 *
 * @param array $cs Case study.
 * @return string
 */
function ranstech_case_study_excerpt( $cs ) {
	$text = '';
	foreach ( (array) ( isset( $cs['blocks'] ) ? $cs['blocks'] : array() ) as $block ) {
		if ( isset( $block['type'], $block['text'] ) && 'p' === $block['type'] ) {
			$text = (string) $block['text'];
			break;
		}
	}
	if ( '' === trim( $text ) && ! empty( $cs['body'] ) ) {
		$text = (string) reset( $cs['body'] );
	}
	if ( '' === trim( $text ) && ! empty( $cs['result'] ) ) {
		$text = (string) $cs['result'];
	}

	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );
	if ( mb_strlen( $text ) > 220 ) {
		$cut  = mb_substr( $text, 0, 220 );
		$last = mb_strrpos( $cut, ' ' );
		$text = rtrim( mb_substr( $cut, 0, $last ? $last : 220 ), " ,.;:" ) . '…';
	}
	return $text;
}

/**
 * Estimated reading time in whole minutes, or 0 for a very short entry.
 *
 * @param array $cs Case study.
 * @return int
 */
function ranstech_case_study_read_time( $cs ) {
	$text = implode( ' ', (array) ( isset( $cs['body'] ) ? $cs['body'] : array() ) );
	$text = $text . ' ' . ( isset( $cs['before'] ) ? $cs['before'] : '' ) . ' ' . ( isset( $cs['after'] ) ? $cs['after'] : '' );
	$text = preg_replace( '/[\x{2018}\x{2019}]/u', "'", (string) $text );
	$words = str_word_count( $text, 0, "'" );
	return $words > 40 ? max( 1, (int) ceil( $words / 200 ) ) : 0;
}

/**
 * Return the case studies to display, newest first.
 *
 * Only real entries are returned: these come from published "Case Studies" posts
 * in wp-admin. There is no built-in fallback set, so the page shows its empty
 * state until a real project is added.
 *
 * @param array $args {
 *     @type int $limit Maximum number to return. Default 12.
 * }
 * @return array List of normalised case studies.
 */
function ranstech_case_studies( $args = array() ) {
	$args  = wp_parse_args( $args, array( 'limit' => 12 ) );
	$limit = max( 1, (int) $args['limit'] );
	$out   = array();
	$batch = 24;
	$page  = 1;

	/*
	 * Entries are filtered *after* they are read, because "written" depends on
	 * the content, not on a query flag. Asking the database for exactly $limit
	 * posts therefore lost a real case study whenever an unfinished entry sat
	 * above it: the empty one was fetched, discarded, and nothing took its
	 * place. Read in batches until the list is full or the posts run out.
	 */
	while ( post_type_exists( 'rgp_case_study' ) && count( $out ) < $limit ) {
		$posts = get_posts( array(
			'post_type'              => 'rgp_case_study',
			'post_status'            => 'publish',
			'numberposts'            => $batch,
			'paged'                  => $page,
			'orderby'                => 'date',
			'order'                  => 'DESC',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		) );
		if ( ! $posts ) {
			break;
		}
		foreach ( $posts as $post ) {
			$entry = ranstech_case_study_entry( $post );
			/*
			 * A draft left lying around in wp-admin must never reach a client
			 * page. The Growth Pack writes a fill-in draft titled "Case study
			 * draft (fill in a real project)", and it only takes one mis-click
			 * to publish it. An entry counts as written once there is a real
			 * body and a real client or outcome; a title on its own is not a
			 * case study.
			 */
			if ( ! ranstech_case_study_is_written( $entry ) ) {
				continue;
			}
			$out[] = $entry;
			if ( count( $out ) >= $limit ) {
				break;
			}
		}
		if ( count( $posts ) < $batch ) {
			break;
		}
		$page++;
	}

	return $out;
}

/**
 * Which categories are actually used, in the canonical order.
 *
 * @param array $studies Case studies.
 * @return array slug => label
 */
function ranstech_case_study_cats_used( $studies ) {
	$used = array();
	foreach ( $studies as $cs ) {
		if ( ! empty( $cs['category'] ) ) {
			$used[ $cs['category'] ] = true;
		}
	}
	$out = array();
	foreach ( ranstech_case_study_cats() as $slug => $label ) {
		if ( isset( $used[ $slug ] ) ) {
			$out[ $slug ] = $label;
		}
	}
	return $out;
}


/**
 * Turn post content into render-safe blocks.
 *
 * The editor content for a case study is a small, deliberate subset: H2/H3,
 * paragraphs, bullet and numbered lists, blockquotes, and images. Each is
 * converted to an array the renderer can print without guessing, so a long
 * write-up reads like an article instead of one wall of escaped text.
 *
 * Anything else is kept as text, never as raw HTML.
 *
 * @param string $content Post content.
 * @return array List of blocks: array( 'type' => ..., ... ).
 */
function ranstech_case_study_blocks( $content ) {
	$content = (string) $content;
	if ( '' === trim( $content ) ) {
		return array();
	}

	$blocks = array();

	// Images first: they are the only block that carries a URL we must keep.
	$content = preg_replace_callback(
		'/<!--\s*wp:image[^>]*-->\s*<figure[^>]*>.*?<img[^>]*src="([^"]+)"(?:[^>]*alt="([^"]*)")?[^>]*>.*?<\/figure>\s*<!--\s*\/wp:image\s*-->/is',
		function ( $m ) {
			$alt = isset( $m[2] ) ? trim( $m[2] ) : '';
			return "\n\n[img:" . $m[1] . ( '' !== $alt ? '|' . $alt : '' ) . "]\n\n";
		},
		$content
	);

	/*
	 * Any <img> still in the content was written by hand (classic editor, pasted
	 * HTML). wp_strip_all_tags() would delete it, so a picture the editor shows
	 * silently disappeared from the page. Block images were already turned into
	 * markers above, so nothing is handled twice.
	 */
	$content = preg_replace_callback(
		'/<img\b[^>]*>/i',
		function ( $m ) {
			if ( ! preg_match( '/\bsrc\s*=\s*(["\'])(.*?)\1/i', $m[0], $src ) ) {
				return '';
			}
			$alt = preg_match( '/\balt\s*=\s*(["\'])(.*?)\1/i', $m[0], $a ) ? $a[2] : '';
			return "\n\n[img:" . $src[2] . ( '' !== $alt ? '|' . $alt : '' ) . "]\n\n";
		},
		$content
	);

	// Headings, before the tags are stripped.
	$content = preg_replace( '/<h2[^>]*>(.*?)<\/h2>/is', "\n\n## $1\n\n", $content );
	$content = preg_replace( '/<h3[^>]*>(.*?)<\/h3>/is', "\n\n### $1\n\n", $content );

	/*
	 * Lists: every item is marked inline inside a single [ul]...[/ul] run. Using
	 * a newline per item split the list into separate paragraphs, and the markers
	 * then survived into the page as literal text.
	 */
	$content = preg_replace( '/<ul[^>]*>(.*?)<\/ul>/is', "\n\n[ul]$1[/ul]\n\n", $content );
	$content = preg_replace( '/<ol[^>]*>(.*?)<\/ol>/is', "\n\n[ol]$1[/ol]\n\n", $content );
	$content = preg_replace( '/<li[^>]*>(.*?)<\/li>/is', "[li]$1[/li]", $content );

	// Quotes.
	$content = preg_replace( '/<blockquote[^>]*>(.*?)<\/blockquote>/is', "\n\n> $1\n\n", $content );

	// Everything else becomes plain text, but keep the paragraph breaks.
	$content = preg_replace( '/<\/p>/i', "\n\n", $content );
	$content = preg_replace( '/<br\s*\/?>/i', "\n", $content );
	$content = wp_strip_all_tags( $content );

	foreach ( preg_split( '/\n\s*\n/', $content ) as $chunk ) {
		$text = trim( $chunk );
		if ( '' === $text ) {
			continue;
		}

		if ( preg_match( '/^\[img:(.+)\]$/', $text, $m ) ) {
			/*
			 * [img:file.jpg] or [img:file.jpg|Alt text describing the picture].
			 *
			 * The source is kept exactly as written. Running esc_url_raw() here
			 * turned a bare filename ("file.jpg") into "http://file.jpg" — a
			 * dead link to a host that does not exist — which also stopped the
			 * renderer from resolving it against the theme's image folder. The
			 * renderer escapes the URL it finally prints.
			 */
			$parts   = explode( '|', $m[1], 2 );
			$blocks[] = array(
				'type' => 'image',
				'src'  => trim( $parts[0] ),
				'alt'  => isset( $parts[1] ) ? sanitize_text_field( trim( $parts[1] ) ) : '',
			);
			continue;
		}
		if ( preg_match( '/^##\s+(.+)$/s', $text, $m ) ) {
			$blocks[] = array( 'type' => 'h2', 'text' => trim( $m[1] ) );
			continue;
		}
		if ( preg_match( '/^###\s+(.+)$/s', $text, $m ) ) {
			$blocks[] = array( 'type' => 'h3', 'text' => trim( $m[1] ) );
			continue;
		}
		if ( preg_match( '/^\[ul\](.*?)\[\/ul\]$/s', $text, $m ) ) {
			$blocks[] = array( 'type' => 'ul', 'items' => ranstech_case_study_items( $m[1] ) );
			continue;
		}
		if ( preg_match( '/^\[ol\](.*?)\[\/ol\]$/s', $text, $m ) ) {
			$blocks[] = array( 'type' => 'ol', 'items' => ranstech_case_study_items( $m[1] ) );
			continue;
		}
		if ( preg_match( '/^>\s*(.+)$/s', $text, $m ) ) {
			$blocks[] = array( 'type' => 'quote', 'text' => trim( $m[1] ) );
			continue;
		}
		if ( preg_match( '/^\|(.+)\|$/', $text ) ) {
			$blocks[] = array( 'type' => 'p', 'text' => $text );
			continue;
		}

		$blocks[] = array( 'type' => 'p', 'text' => $text );
	}

	return $blocks;
}

/**
 * Split a marker-wrapped list into clean items.
 *
 * @param string $raw List body.
 * @return array
 */
function ranstech_case_study_items( $raw ) {
	$raw   = (string) $raw;
	$items = array();

	if ( false !== strpos( $raw, '[li]' ) ) {
		preg_match_all( '/\[li\](.*?)\[\/li\]/s', $raw, $m );
		foreach ( $m[1] as $item ) {
			$item = trim( preg_replace( '/\s+/', ' ', $item ) );
			if ( '' !== $item ) {
				$items[] = $item;
			}
		}
		return $items;
	}

	// Fallback: dash-prefixed lines, as before.
	foreach ( preg_split( '/\n/', $raw ) as $line ) {
		$line = trim( preg_replace( '/^[-*•]\s*/', '', trim( $line ) ) );
		if ( '' !== $line ) {
			$items[] = $line;
		}
	}
	return $items;
}

/**
 * Provenance badge: what the entry can actually back up.
 *
 * @param array $cs Case study.
 * @return string HTML, or '' when there is nothing honest to say.
 */
function ranstech_case_study_badge( $cs ) {
	if ( ! empty( $cs['service'] ) ) {
		// An engagement type we build, not a named result.
		return '<span class="cs-badge cs-badge--capability">Service walkthrough</span>';
	}
	if ( ! empty( $cs['verified'] ) ) {
		return '<span class="cs-badge cs-badge--verified">Client project</span>';
	}
	return '';
}

/**
 * Defaults every renderer can rely on.
 *
 * @param array $cs Case study.
 * @return array
 */
function ranstech_case_study_defaults( $cs ) {
	return wp_parse_args( $cs, array(
		'title'      => '',
		'slug'       => '',
		'url'        => '',
		'client'     => '',
		'sector'     => '',
		'before'     => '',
		'after'      => '',
		'result'     => '',
		'tools'      => '',
		'tools_list' => array(),
		'excerpt'    => '',
		'read_time'  => 0,
		'date'       => '',
		'date_iso'   => '',
		'hero'       => '',
		'metrics'    => array(),
		'timeline'   => '',
		'process'    => array(),
		'outcome'    => array(),
		'body'       => array(),
		'blocks'     => array(),
		'category'   => '',
		'verified'   => false,
		'service'    => false,
		'callflow'   => false,
		'pricing'    => '',
	) );
}

/**
 * Render one case study as a list card.
 *
 * A card is a teaser, not the story: category, title, who it was for, how long
 * it takes to read, the opening paragraph and the result. The full write-up,
 * the call replay and the price table live on the case study's own page at
 * /case-study/{slug}/, which keeps the list scannable however many studies are
 * published and gives each one a URL worth sharing.
 *
 * @param array $cs       Case study as returned by ranstech_case_studies().
 * @param int   $index    1-based position, shown as the card number.
 * @param bool  $featured Render the larger, two-column layout.
 * @return string HTML.
 */
function ranstech_render_case_study( $cs, $index = 1, $featured = false ) {
	$cs = ranstech_case_study_defaults( $cs );

	$cats   = ranstech_case_study_cats();
	$cat    = $cs['category'];
	$anchor = '' !== $cs['slug'] ? $cs['slug'] : sanitize_title( $cs['title'] );
	$url    = '' !== $cs['url'] ? $cs['url'] : ranstech_case_study_url( $cs['slug'] );
	$side   = ( '' !== $cs['hero'] || '' !== $cs['result'] );

	$class = 'cs-card';
	if ( $featured ) {
		$class .= ' cs-card--featured';
	}
	if ( ! $side ) {
		$class .= ' cs-card--solo';
	}

	$html  = '<article class="' . esc_attr( $class ) . '" id="' . esc_attr( $anchor ) . '" data-cat="' . esc_attr( $cat ) . '" data-reveal>';
	$html .= '<div class="cs-card__grid"><div class="cs-card__main">';

	$html .= '<div class="cs-card__meta">';
	$html .= '<span class="cs-card__num" aria-hidden="true">' . esc_html( str_pad( (string) $index, 2, '0', STR_PAD_LEFT ) ) . '</span>';
	if ( $cat && isset( $cats[ $cat ] ) ) {
		$html .= '<span class="cs-card__cat">' . esc_html( $cats[ $cat ] ) . '</span>';
	}
	$html .= ranstech_case_study_badge( $cs ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
	$html .= '</div>';

	if ( '' !== $cs['title'] ) {
		// The title link covers the whole card (see .cs-card__title a::after), so
		// the card is one big target without turning the text into one.
		$html .= '<h2 class="cs-card__title"><a href="' . esc_url( $url ) . '">' . esc_html( $cs['title'] ) . '</a></h2>';
	}

	$byline = array_filter( array( $cs['client'], $cs['sector'] ) );
	if ( $byline ) {
		$html .= '<p class="cs-card__client">' . implode( '<span class="rt-sep" aria-hidden="true"></span>', array_map( 'esc_html', $byline ) ) . '</p>';
	}

	$facts = array();
	if ( ! empty( $cs['read_time'] ) ) {
		$facts[] = sprintf( _n( '%d min read', '%d min read', (int) $cs['read_time'], 'ranstech-digital' ), (int) $cs['read_time'] );
	}
	if ( '' !== $cs['timeline'] ) {
		$facts[] = 'Delivered in ' . $cs['timeline'];
	}
	if ( '' !== $cs['date'] ) {
		$facts[] = $cs['date'];
	}
	if ( $facts ) {
		$html .= '<p class="cs-card__time">' . implode( '<span class="rt-sep" aria-hidden="true"></span>', array_map( 'esc_html', $facts ) ) . '</p>';
	}

	if ( '' !== $cs['excerpt'] ) {
		$html .= '<p class="cs-card__excerpt">' . esc_html( $cs['excerpt'] ) . '</p>';
	}

	if ( $cs['tools_list'] ) {
		$html .= '<div class="cs-card__foot"><span class="cs-tools__label">Tools</span><span class="cs-tools__list">';
		foreach ( $cs['tools_list'] as $tool ) {
			$html .= '<span class="cs-chip">' . esc_html( $tool ) . '</span>';
		}
		$html .= '</span></div>';
	}

	if ( '' !== $url ) {
		$html .= '<p class="cs-card__more-wrap"><a class="cs-card__more" href="' . esc_url( $url ) . '">'
			. esc_html__( 'Read the case study', 'ranstech-digital' )
			. '</a></p>';
	}

	$html .= '</div>';

	if ( $side ) {
		$html .= '<aside class="cs-card__side">';
		if ( '' !== $cs['hero'] ) {
			$size  = ranstech_case_media_size( $cs['hero'] );
			$dims  = $size ? ' width="' . $size[0] . '" height="' . $size[1] . '"' : '';
			$html .= '<figure class="cs-card__media"><img src="' . esc_url( $cs['hero'] ) . '" alt="" loading="lazy"' . $dims . '></figure>';
		}
		if ( '' !== $cs['result'] ) {
			$html .= '<p class="cs-result"><span>Result</span>' . esc_html( $cs['result'] ) . '</p>';
		}
		$html .= '</aside>';
	}

	$html .= '</div></article>';

	return $html;
}

/**
 * Render the article body of one case study, for its own page.
 *
 * @param array $cs Case study.
 * @return string HTML.
 */
function ranstech_render_case_study_article( $cs ) {
	$cs   = ranstech_case_study_defaults( $cs );
	$html = '';

	if ( '' !== $cs['hero'] ) {
		$size = ranstech_case_media_size( $cs['hero'] );
		$dims = $size ? ' width="' . $size[0] . '" height="' . $size[1] . '"' : '';
		$html .= '<figure class="cs-figure cs-figure--hero">'
			. '<img src="' . esc_url( $cs['hero'] ) . '" alt="' . esc_attr( $cs['title'] ) . '"' . $dims . '>'
			. '</figure>';
	}

	if ( '' !== $cs['result'] ) {
		$html .= '<p class="cs-result cs-result--lead"><span>Result</span>' . esc_html( $cs['result'] ) . '</p>';
	}

	if ( ! empty( $cs['blocks'] ) && is_array( $cs['blocks'] ) ) {
		// The page title is the h1 here, so the write-up's headings are h2/h3.
		$html .= '<div class="cs-body">' . ranstech_render_case_study_blocks( $cs['blocks'], 'h2' ) . '</div>';
	} elseif ( ! empty( $cs['body'] ) && is_array( $cs['body'] ) ) {
		// Fallback for entries saved before blocks existed.
		$html .= '<div class="cs-body">';
		foreach ( $cs['body'] as $paragraph ) {
			if ( '' === trim( (string) $paragraph ) ) {
				continue;
			}
			$html .= '<p>' . esc_html( $paragraph ) . '</p>';
		}
		$html .= '</div>';
	}

	if ( ! empty( $cs['callflow'] ) ) {
		$html .= ranstech_render_call_replay();
	}

	if ( '' !== $cs['pricing'] ) {
		$html .= ranstech_render_pricing_from_text( $cs['pricing'] );
	}

	if ( '' !== $cs['before'] || '' !== $cs['after'] ) {
		$html .= '<div class="cs-ba">';
		if ( '' !== $cs['before'] ) {
			$html .= '<div class="cs-ba__col cs-ba__before"><h3>Before</h3><p>' . esc_html( $cs['before'] ) . '</p></div>';
		}
		if ( '' !== $cs['after'] ) {
			$html .= '<div class="cs-ba__col cs-ba__after"><h3>After</h3><p>' . esc_html( $cs['after'] ) . '</p></div>';
		}
		$html .= '</div>';
	}

	if ( ! empty( $cs['metrics'] ) && is_array( $cs['metrics'] ) ) {
		$html .= '<ul class="cs-metrics">';
		foreach ( $cs['metrics'] as $metric ) {
			$value = isset( $metric[0] ) ? $metric[0] : '';
			$label = isset( $metric[1] ) ? $metric[1] : '';
			if ( '' === $value && '' === $label ) {
				continue;
			}
			$html .= '<li><strong>' . esc_html( $value ) . '</strong><span>' . esc_html( $label ) . '</span></li>';
		}
		$html .= '</ul>';
	}

	if ( ! empty( $cs['process'] ) && is_array( $cs['process'] ) ) {
		$html .= '<div class="cs-process">';
		$html .= '<p class="cs-process__label">How it was delivered</p>';
		$html .= '<ol class="cs-process__list">';
		foreach ( $cs['process'] as $step ) {
			$when = isset( $step[0] ) ? $step[0] : '';
			$what = isset( $step[1] ) ? $step[1] : '';
			$why  = isset( $step[2] ) ? $step[2] : '';
			$html .= '<li><span class="cs-process__when">' . esc_html( $when ) . '</span>'
				. '<strong>' . esc_html( $what ) . '</strong>'
				. ( $why ? '<p>' . esc_html( $why ) . '</p>' : '' ) . '</li>';
		}
		$html .= '</ol></div>';
	}

	return $html;
}
