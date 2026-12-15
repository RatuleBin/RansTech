<?php
/**
 * Tools: a downloadable library of what RansTech builds.
 *
 * Backend: a "Tool" post type with two fields that matter — a name (the post
 * title) and a GitHub URL. Everything else is resolved from GitHub: the latest
 * release, its version, its download file and its size. No file ever has to be
 * uploaded to WordPress.
 *
 * Frontend: /tools/ lists them and /tools/download/<id>/ serves the download.
 *
 * Downloads go through a theme endpoint rather than pointing straight at GitHub
 * so that a) download counts are real, and b) a repo whose name or branch later
 * changes still resolves instead of leaving a dead link on the page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* -------------------------------------------------------------------------
 * Post type
 * ---------------------------------------------------------------------- */

add_action( 'init', function () {
	register_post_type( 'rt_tool', array(
		'labels' => array(
			'name'          => __( 'Tools', 'ranstech-digital' ),
			'singular_name' => __( 'Tool', 'ranstech-digital' ),
			'add_new_item'  => __( 'Add tool', 'ranstech-digital' ),
			'edit_item'     => __( 'Edit tool', 'ranstech-digital' ),
			'search_items'  => __( 'Search tools', 'ranstech-digital' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-download',
		'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
		'menu_position' => 26,
	) );
} );

/* -------------------------------------------------------------------------
 * Editor fields
 * ---------------------------------------------------------------------- */

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'rt_tool_source', __( 'GitHub source', 'ranstech-digital' ), function ( $post ) {
		wp_nonce_field( 'rt_tool_meta', 'rt_tool_nonce' );
		$url     = get_post_meta( $post->ID, '_rt_github', true );
		$invalid = (string) get_post_meta( $post->ID, '_rt_github_invalid', true );
		?>
		<?php if ( $invalid && ! $url ) : ?>
			<?php /* Never silently discard what was typed: it is probably one character off. */ ?>
			<p style="color:#b32d2e"><strong><?php esc_html_e( 'That did not look like a GitHub repository URL:', 'ranstech-digital' ); ?></strong>
				<code><?php echo esc_html( $invalid ); ?></code></p>
		<?php endif; ?>
		<p>
			<label for="rt_github"><strong><?php esc_html_e( 'GitHub repository URL', 'ranstech-digital' ); ?></strong></label><br>
			<input type="url" class="widefat code" id="rt_github" name="rt_github" value="<?php echo esc_attr( $url ? $url : ( $invalid ? $invalid : '' ) ); ?>"
				placeholder="https://github.com/you/tool-name" autocomplete="off">
		</p>
		<p class="description">
			<?php esc_html_e( 'Paste the repository URL. The newest release is used if there is one; otherwise the default branch is offered as a ZIP. Accepts https://github.com/owner/repo, .git, or a /tree/branch link.', 'ranstech-digital' ); ?>
		</p>
		<?php if ( $url ) : ?>
			<?php $release = ranstech_tool_release( $post->ID ); ?>
			<p><strong><?php esc_html_e( 'Resolved now:', 'ranstech-digital' ); ?></strong>
				<?php if ( is_wp_error( $release ) ) : ?>
					<span style="color:#b32d2e"><?php echo esc_html( $release->get_error_message() ); ?></span>
				<?php else : ?>
					<code><?php echo esc_html( $release['label'] ); ?></code>
					<?php if ( $release['size'] ) : ?>
						<span class="rt-sep" aria-hidden="true"></span><?php echo esc_html( size_format( $release['size'] ) ); ?>
					<?php endif; ?>
					<span class="rt-sep" aria-hidden="true"></span><?php echo esc_html( $release['source'] ); ?>
				<?php endif; ?>
			</p>
		<?php endif; ?>
		<?php
		$version = get_post_meta( $post->ID, '_rt_version', true );
		$license = get_post_meta( $post->ID, '_rt_license', true );
		?>
		<p>
			<label for="rt_version"><strong><?php esc_html_e( 'Version (optional)', 'ranstech-digital' ); ?></strong></label>
			<input type="text" class="regular-text" id="rt_version" name="rt_version" value="<?php echo esc_attr( $version ); ?>" placeholder="1.0.0">
			<span class="description"><?php esc_html_e( 'Leave blank to use the release tag from GitHub.', 'ranstech-digital' ); ?></span>
		</p>
		<p>
			<label for="rt_license"><strong><?php esc_html_e( 'License (optional)', 'ranstech-digital' ); ?></strong></label>
			<input type="text" class="regular-text" id="rt_license" name="rt_license" value="<?php echo esc_attr( $license ); ?>" placeholder="MIT">
		</p>
		<?php
	}, 'rt_tool', 'normal', 'high' );
} );

add_action( 'save_post', function ( $post_id ) {
	if ( 'rt_tool' !== get_post_type( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['rt_tool_nonce'] ) || ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['rt_tool_nonce'] ) ), 'rt_tool_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$previous = (string) get_post_meta( $post_id, '_rt_github', true );
	$url      = isset( $_POST['rt_github'] ) ? trim( wp_unslash( $_POST['rt_github'] ) ) : '';
	if ( $url && ! ranstech_github_parse( $url ) ) {
		// Keep what was typed so it can be corrected, but store nothing usable.
		update_post_meta( $post_id, '_rt_github_invalid', $url );
		$url = '';
	} else {
		delete_post_meta( $post_id, '_rt_github_invalid' );
	}
	update_post_meta( $post_id, '_rt_github', esc_url_raw( $url ) );

	foreach ( array( 'version' => 'sanitize_text_field', 'license' => 'sanitize_text_field' ) as $k => $cb ) {
		$v = isset( $_POST[ 'rt_' . $k ] ) ? call_user_func( $cb, wp_unslash( $_POST[ 'rt_' . $k ] ) ) : '';
		if ( $v ) {
			update_post_meta( $post_id, '_rt_' . $k, $v );
		} else {
			delete_post_meta( $post_id, '_rt_' . $k );
		}
	}

	/*
	 * A changed repository must not reuse the previous resolution — but an
	 * unchanged one should keep it. Clearing on every save meant each edit
	 * was followed by a fresh set of GitHub calls on the next page view.
	 */
	$saved = (string) get_post_meta( $post_id, '_rt_github', true );
	if ( $saved !== $previous ) {
		delete_transient( 'rt_tool_release_' . $post_id );
		delete_transient( 'rt_tool_release_' . $post_id . '_err' );
		delete_transient( 'rt_tool_release_' . $post_id . '_noasset' );
	}
} );

/* -------------------------------------------------------------------------
 * GitHub URL parsing and resolution
 * ---------------------------------------------------------------------- */

/**
 * Turn any common GitHub URL into owner/repo.
 *
 * @param string $url Any GitHub repository URL.
 * @return array|false array( owner, repo ) or false.
 */
function ranstech_github_parse( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return false;
	}

	// git@github.com:owner/repo.git
	if ( preg_match( '#^git@github\.com:([A-Za-z0-9_.-]+)/([A-Za-z0-9_.-]+?)(?:\.git)?$#i', $url, $m ) ) {
		return array( $m[1], $m[2] );
	}

	// Any scheme, with or without www, optional /tree/<branch> etc.
	if ( ! preg_match( '#^(?:https?://)?(?:www\.)?github\.com/([A-Za-z0-9_.-]+)/([A-Za-z0-9_.-]+)#i', $url, $m ) ) {
		return false;
	}

	$owner = $m[1];
	$repo  = preg_replace( '/\.git$/i', '', $m[2] );

	// Guard against /orgs, /users, /settings and similar non-repo paths.
	if ( in_array( strtolower( $owner ), array( 'orgs', 'users', 'settings', 'features', 'about', 'pricing', 'login' ), true ) ) {
		return false;
	}
	if ( '' === $repo || in_array( strtolower( $repo ), array( 'tree', 'blob', 'releases', 'issues', 'pulls' ), true ) ) {
		return false;
	}

	return array( $owner, $repo );
}

/**
 * GitHub API request, with an optional token from Settings.
 *
 * A token lifts the unauthenticated limit (60/hour) which matters if several
 * tools are resolved at once on a busy site.
 *
 * @param string $path API path, e.g. "repos/owner/repo/releases/latest".
 * @return array|WP_Error Decoded body.
 */
function ranstech_github_api( $path ) {
	$cache_key = 'rt_gh_' . md5( $path );
	$cached    = get_transient( $cache_key );
	if ( is_array( $cached ) ) {
		return $cached;
	}

	$args = array(
		'timeout' => 12,
		'headers' => array(
			'Accept'     => 'application/vnd.github+json',
			'User-Agent' => 'RansTech-Digital/' . wp_get_theme()->get( 'Version' ),
		),
	);

	$token = function_exists( 'rgp_opt' ) ? rgp_opt( 'github_token' ) : '';
	if ( ! $token ) {
		$token = get_theme_mod( 'ranstech_github_token', '' );
	}
	if ( $token ) {
		$args['headers']['Authorization'] = 'Bearer ' . $token;
	}

	$res = wp_remote_get( 'https://api.github.com/' . ltrim( $path, '/' ), $args );
	if ( is_wp_error( $res ) ) {
		return $res;
	}

	$code = (int) wp_remote_retrieve_response_code( $res );
	$body = json_decode( wp_remote_retrieve_body( $res ), true );

	if ( 404 === $code ) {
		return new WP_Error( 'rt_gh_404', __( 'GitHub could not find that repository, or it has no releases.', 'ranstech-digital' ) );
	}
	if ( 403 === $code || 429 === $code ) {
		return new WP_Error( 'rt_gh_limit', __( 'GitHub rate limit reached. Add a token in Settings, or try again in an hour.', 'ranstech-digital' ) );
	}
	if ( $code < 200 || $code >= 300 ) {
		return new WP_Error( 'rt_gh_http', sprintf( __( 'GitHub returned status %d.', 'ranstech-digital' ), $code ) );
	}
	if ( ! is_array( $body ) ) {
		return new WP_Error( 'rt_gh_body', __( 'GitHub returned an unexpected response.', 'ranstech-digital' ) );
	}

	// Repo metadata changes rarely; releases change with each tag.
	set_transient( $cache_key, $body, 30 * MINUTE_IN_SECONDS );
	return $body;
}

/**
 * Pick the best downloadable file from a release.
 *
 * Prefers a .zip, then .tar.gz, then any archive. Source-code zips that GitHub
 * attaches automatically are the last resort because they have no stable size.
 *
 * @param array $release Release payload.
 * @return array|null array( url, name, size ) or null.
 */
function ranstech_tool_best_asset( $release ) {
	$assets = isset( $release['assets'] ) && is_array( $release['assets'] ) ? $release['assets'] : array();
	$ranked = array();

	foreach ( $assets as $asset ) {
		if ( empty( $asset['browser_download_url'] ) ) {
			continue;
		}
		$name = isset( $asset['name'] ) ? (string) $asset['name'] : '';
		$low  = strtolower( $name );
		if ( preg_match( '/\.(zip)$/', $low ) ) {
			$score = 3;
		} elseif ( preg_match( '/\.(tar\.gz|tgz)$/', $low ) ) {
			$score = 2;
		} elseif ( preg_match( '/\.(tar|gz|7z|rar)$/', $low ) ) {
			$score = 1;
		} else {
			continue; // Executables and checksums are not the download.
		}
		$ranked[] = array(
			'score' => $score,
			'url'   => $asset['browser_download_url'],
			'name'  => $name,
			'size'  => isset( $asset['size'] ) ? (int) $asset['size'] : 0,
		);
	}

	if ( ! $ranked ) {
		return null;
	}

	usort( $ranked, function ( $a, $b ) {
		return $b['score'] - $a['score'];
	} );

	return $ranked[0];
}

/**
 * Resolve what a tool downloads, caching the answer.
 *
 * Order of preference:
 *   1. newest release with a downloadable archive,
 *   2. the repository's default branch as a ZIP (works for repos with no releases).
 *
 * @param int  $post_id Tool post ID.
 * @param bool $fresh   Bypass the cache.
 * @return array|WP_Error {
 *     @type string $url    Direct GitHub download URL.
 *     @type string $label  Human label, e.g. "v1.2.0" or "main branch".
 *     @type int    $size   Bytes, or 0 if unknown.
 *     @type string $source "release" or "archive".
 *     @type string $repo   owner/repo.
 * }
 */
function ranstech_tool_release( $post_id, $fresh = false ) {
	$post_id = (int) $post_id;
	$key     = 'rt_tool_release_' . $post_id;

	if ( ! $fresh ) {
		$cached = get_transient( $key );
		if ( is_array( $cached ) ) {
			return $cached;
		}
	}

	/*
	 * A failed lookup is remembered for a couple of minutes. The admin list
	 * table renders one cell per tool, and without this every column refresh
	 * spent an API call on a repository that is gone — on a shared IP with no
	 * token that alone is enough to exhaust the 60/hour budget and make the
	 * working tools look broken too.
	 */
	$failed = get_transient( $key . '_err' );
	if ( ! $fresh && is_array( $failed ) && isset( $failed['msg'] ) ) {
		return new WP_Error( 'rt_gh_cached', $failed['msg'] );
	}

	$url   = (string) get_post_meta( $post_id, '_rt_github', true );
	$parts = ranstech_github_parse( $url );
	if ( ! $parts ) {
		return new WP_Error( 'rt_no_repo', __( 'Add a valid GitHub repository URL.', 'ranstech-digital' ) );
	}

	$remember_failure = function ( $err ) use ( $key ) {
		if ( is_wp_error( $err ) ) {
			set_transient( $key . '_err', array( 'msg' => $err->get_error_message() ), 3 * MINUTE_IN_SECONDS );
		}
		return $err;
	};
	list( $owner, $repo ) = $parts;
	$slug = $owner . '/' . $repo;

	// 1. Newest release, unless a recent attempt found no archive in it.
	if ( ! get_transient( $key . '_noasset' ) ) {
		$release = ranstech_github_api( 'repos/' . $slug . '/releases/latest' );
		if ( ! is_wp_error( $release ) ) {
			$asset = ranstech_tool_best_asset( $release );
			if ( $asset ) {
				$out = array(
					'url'    => $asset['url'],
					'label'  => ! empty( $release['tag_name'] ) ? $release['tag_name'] : $asset['name'],
					'size'   => $asset['size'],
					'source' => 'release',
					'repo'   => $slug,
					'name'   => $asset['name'],
				);
				delete_transient( $key . '_err' );
				set_transient( $key, $out, 6 * HOUR_IN_SECONDS );
				return $out;
			}
			/*
			 * A latest release with no archive attached (only checksums, or a
			 * tag with no assets). Falling through to the branch ZIP is right,
			 * but the next page view would ask GitHub about the release again,
			 * so note it and skip straight to the ZIP for a few hours.
			 */
			set_transient( $key . '_noasset', 1, 6 * HOUR_IN_SECONDS );
		}
	}

	// 2. Default branch as a ZIP.
	$info   = ranstech_github_api( 'repos/' . $slug );
	$branch = ( is_array( $info ) && ! empty( $info['default_branch'] ) ) ? $info['default_branch'] : '';

	if ( ! $branch ) {
		// No branch known: the repo itself is unreachable, so report why.
		if ( is_wp_error( $info ) ) {
			return $remember_failure( $info );
		}
		$branch = 'main';
	}

	delete_transient( $key . '_err' );
	$out = array(
		'url'    => 'https://codeload.github.com/' . $slug . '/zip/refs/heads/' . rawurlencode( $branch ),
		'label'  => $branch . ' ' . __( 'branch', 'ranstech-digital' ),
		'size'   => 0,
		'source' => 'archive',
		'repo'   => $slug,
		'name'   => $repo . '-' . $branch . '.zip',
	);
	set_transient( $key, $out, 6 * HOUR_IN_SECONDS );
	return $out;
}

/**
 * The public download URL for a tool.
 *
 * @param int $post_id Tool post ID.
 * @return string
 */
function ranstech_tool_download_url( $post_id ) {
	return home_url( '/tools/download/' . (int) $post_id . '/' );
}

/* -------------------------------------------------------------------------
 * Route: /tools/
 * ---------------------------------------------------------------------- */

add_action( 'init', function () {
	add_rewrite_rule( '^tools/?$', 'index.php?rt_tools=1', 'top' );
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'rt_tools';
	return $vars;
} );

/**
 * Is there a published page at /tools/ ?
 *
 * get_page_by_path() ignores post status, so a draft or trashed page used to
 * count as "the page exists" and the route stepped aside for a page WordPress
 * would never serve — leaving the visitor on the front page.
 *
 * @return WP_Post|null
 */
function ranstech_tools_page() {
	$page = get_page_by_path( 'tools', OBJECT, 'page' );
	return ( $page && 'publish' === $page->post_status ) ? $page : null;
}

/*
 * Let a real page win over the theme's own route: the rewrite rule is added
 * "top", so it is matched before WordPress's page rule for the same slug.
 * Without this the request stayed on a query var core does not know, and once
 * the route below stepped aside for the page the front page was rendered
 * instead of the page.
 */
add_filter( 'request', function ( $query_vars ) {
	if ( empty( $query_vars['rt_tools'] ) ) {
		return $query_vars;
	}
	$page = ranstech_tools_page();
	if ( ! $page ) {
		return $query_vars;
	}
	return array( 'page_id' => (int) $page->ID );
} );

/**
 * Render the tools page for the routed URL.
 *
 * A published page with the slug "tools" is left to WordPress, which picks up
 * page-tools.php by slug; everything else is served straight from the theme.
 */
add_action( 'template_redirect', function () {
	// get_query_var() covers a flushed rule; ranstech_is_tools_view() covers the
	// case where the rule was never registered — the path is enough either way.
	if ( ! get_query_var( 'rt_tools' ) && ! ranstech_is_tools_view() ) {
		return;
	}
	if ( ranstech_tools_page() ) {
		return;
	}

	status_header( 200 );
	if ( isset( $GLOBALS['wp_query'] ) ) {
		$GLOBALS['wp_query']->is_404  = false;
		$GLOBALS['wp_query']->is_home = false;
	}
	include get_template_directory() . '/page-tools.php';
	exit;
}, 6 );

/**
 * A pointer at the top of the Tools list: add a tool, then look at /tools/.
 */
add_action( 'admin_notices', function () {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'edit-rt_tool' !== $screen->id ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p><strong>%s</strong> %s <a href="%s" target="_blank" rel="noopener">%s</a></p></div>',
		esc_html__( 'Two fields is all it takes:', 'ranstech-digital' ),
		esc_html__( 'give the tool a name, paste its GitHub URL, publish. Visitors can then download it from the public page at', 'ranstech-digital' ),
		esc_url( home_url( '/tools/' ) ),
		esc_html( home_url( '/tools/' ) )
	);
} );

/* -------------------------------------------------------------------------
 * Download endpoint:  /tools/download/<id>/
 * ---------------------------------------------------------------------- */

add_action( 'init', function () {
	add_rewrite_rule( '^tools/download/([0-9]+)/?$', 'index.php?rt_tool_download=$matches[1]', 'top' );
} );

add_filter( 'query_vars', function ( $vars ) {
	$vars[] = 'rt_tool_download';
	return $vars;
} );

/**
 * The tool ID being downloaded.
 *
 * Read from the query var when the rewrite rule is registered, and from the
 * path otherwise. Rewrite rules only exist after a flush, which never happens
 * on a theme *update*, so relying on the rule alone made every download link
 * 404 until someone re-saved Permalinks. Parsing the path means a freshly
 * uploaded theme works on the first click.
 *
 * @return int
 */
function ranstech_tool_download_id() {
	$id = (int) get_query_var( 'rt_tool_download' );
	if ( $id ) {
		return $id;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path, $home . '/' ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}
	if ( preg_match( '#^tools/download/([0-9]+)/?$#', strtolower( $path ), $m ) ) {
		return (int) $m[1];
	}
	return 0;
}

add_action( 'template_redirect', function () {
	$id = ranstech_tool_download_id();
	if ( ! $id ) {
		return;
	}

	$post = get_post( $id );

	/*
	 * Only a public tool is downloadable. Contributors can create tools, so a
	 * private entry is someone's work in progress and a password-protected one
	 * is deliberately withheld; neither may be fetched by guessing an ID. A
	 * logged-in user who can edit the tool still gets it, so "Test download"
	 * works on a draft.
	 */
	$exists  = $post && 'rt_tool' === $post->post_type;
	$public  = $exists && 'publish' === $post->post_status && '' === (string) $post->post_password;
	$preview = $exists && current_user_can( 'edit_post', $post->ID );

	if ( ! $exists || ( ! $public && ! $preview ) ) {
		wp_die( esc_html__( 'That tool could not be found.', 'ranstech-digital' ), '', array( 'response' => 404 ) );
	}

	$release = ranstech_tool_release( $id );
	if ( is_wp_error( $release ) ) {
		wp_die(
			esc_html( $release->get_error_message() ),
			esc_html__( 'Download unavailable', 'ranstech-digital' ),
			array( 'response' => 502 )
		);
	}

	// Count public downloads only: an editor testing a draft is not a visitor.
	if ( $public ) {
		$count = (int) get_post_meta( $id, '_rt_downloads', true );
		update_post_meta( $id, '_rt_downloads', $count + 1 );
	}

	/**
	 * Filter the URL a download redirects to.
	 *
	 * @param string $url   GitHub download URL.
	 * @param int    $id    Tool post ID.
	 * @param array  $release Resolved release data.
	 */
	$target = apply_filters( 'ranstech_tool_download_target', $release['url'], $id, $release );
	$target = esc_url_raw( $target );

	if ( ! $target ) {
		wp_die( esc_html__( 'This tool has no downloadable file yet.', 'ranstech-digital' ), '', array( 'response' => 502 ) );
	}

	/*
	 * A redirect keeps large files off this server. GitHub answers an asset URL
	 * with a 302 to its CDN carrying Content-Disposition: attachment, so the
	 * browser saves the file instead of navigating to it. The redirect is marked
	 * as such and the file name is sent as a hint for tools that follow headers.
	 */
	if ( ! headers_sent() ) {
		nocache_headers();
		if ( ! empty( $release['name'] ) ) {
			header( 'X-Download-Filename: ' . str_replace( array( "\r", "\n" ), '', (string) $release['name'] ) );
		}
	}
	wp_redirect( $target, 302 );
	exit;
}, 5 );

/* -------------------------------------------------------------------------
 * Admin listing niceties
 * ---------------------------------------------------------------------- */

add_filter( 'manage_rt_tool_posts_columns', function ( $cols ) {
	$new = array();
	foreach ( $cols as $k => $v ) {
		$new[ $k ] = $v;
		if ( 'title' === $k ) {
			$new['rt_repo']      = __( 'Repository', 'ranstech-digital' );
			$new['rt_resolved']  = __( 'Serves', 'ranstech-digital' );
			$new['rt_downloads'] = __( 'Downloads', 'ranstech-digital' );
		}
	}
	return $new;
} );

add_action( 'manage_rt_tool_posts_custom_column', function ( $col, $post_id ) {
	if ( 'rt_repo' === $col ) {
		$parts = ranstech_github_parse( get_post_meta( $post_id, '_rt_github', true ) );
		echo $parts ? '<code>' . esc_html( $parts[0] . '/' . $parts[1] ) . '</code>' : '<span class="rt-empty-cell">Not set</span>';
	}
	if ( 'rt_resolved' === $col ) {
		$r = ranstech_tool_release( $post_id );
		if ( is_wp_error( $r ) ) {
			echo '<span style="color:#b32d2e">' . esc_html( $r->get_error_message() ) . '</span>';
		} else {
			echo esc_html( $r['label'] ) . '<br><small>' . esc_html( $r['source'] ) . '</small>';
		}
	}
	if ( 'rt_downloads' === $col ) {
		echo (int) get_post_meta( $post_id, '_rt_downloads', true );
	}
}, 10, 2 );

/**
 * Row action to refresh a tool's cached release.
 */
add_filter( 'post_row_actions', function ( $actions, $post ) {
	if ( 'rt_tool' !== $post->post_type ) {
		return $actions;
	}
	$url = wp_nonce_url(
		admin_url( 'admin-post.php?action=rt_refresh_tool&id=' . $post->ID ),
		'rt_refresh_tool_' . $post->ID
	);
	$actions['rt_refresh'] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Refresh from GitHub', 'ranstech-digital' ) . '</a>';
	$actions['rt_view']    = '<a href="' . esc_url( ranstech_tool_download_url( $post->ID ) ) . '">' . esc_html__( 'Test download', 'ranstech-digital' ) . '</a>';
	return $actions;
}, 10, 2 );

add_action( 'admin_post_rt_refresh_tool', function () {
	$id = isset( $_GET['id'] ) ? (int) $_GET['id'] : 0;
	if ( ! $id || ! current_user_can( 'edit_post', $id ) || ! check_admin_referer( 'rt_refresh_tool_' . $id ) ) {
		wp_die( esc_html__( 'Not allowed.', 'ranstech-digital' ) );
	}
	$r = ranstech_tool_release( $id, true );
	$msg = is_wp_error( $r ) ? 'error' : 'refreshed';
	wp_safe_redirect( add_query_arg( 'rt_tool_refreshed', $msg, admin_url( 'edit.php?post_type=rt_tool' ) ) );
	exit;
} );

add_action( 'admin_notices', function () {
	if ( ! isset( $_GET['rt_tool_refreshed'] ) ) {
		return;
	}
	$ok = 'refreshed' === sanitize_key( wp_unslash( $_GET['rt_tool_refreshed'] ) );
	printf(
		'<div class="notice %s is-dismissible"><p>%s</p></div>',
		$ok ? 'notice-success' : 'notice-error',
		$ok
			? esc_html__( 'Refreshed from GitHub.', 'ranstech-digital' )
			: esc_html__( 'Could not read that repository. Check the URL, or the rate limit.', 'ranstech-digital' )
	);
} );

/* -------------------------------------------------------------------------
 * Data for the public page
 * ---------------------------------------------------------------------- */

/**
 * Published tools, newest first.
 *
 * @param array $args Optional overrides for get_posts().
 * @return array List of array( post, release ).
 */
function ranstech_tools( $args = array() ) {
	$posts = get_posts( wp_parse_args( $args, array(
		'post_type'   => 'rt_tool',
		'post_status' => 'publish',
		'numberposts' => 24,
		'orderby'     => 'menu_order date',
		'order'       => 'ASC',
	) ) );

	$out = array();
	foreach ( $posts as $post ) {
		$out[] = array(
			'post'    => $post,
			'release' => ranstech_tool_release( $post->ID ),
			'url'     => ranstech_tool_download_url( $post->ID ),
			'count'   => (int) get_post_meta( $post->ID, '_rt_downloads', true ),
			'version' => (string) get_post_meta( $post->ID, '_rt_version', true ),
			'license' => (string) get_post_meta( $post->ID, '_rt_license', true ),
		);
	}
	return $out;
}

/**
 * Is the current request the tools page?
 *
 * @return bool
 */
function ranstech_is_tools_view() {
	if ( is_page( 'tools' ) || is_page_template( 'page-tools.php' ) ) {
		return true;
	}
	$path = trim( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH ), '/' );
	$home = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path, $home . '/' ) ) {
		$path = trim( substr( $path, strlen( $home ) ), '/' );
	}
	return 'tools' === strtolower( $path );
}
