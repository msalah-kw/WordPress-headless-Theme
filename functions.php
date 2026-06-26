<?php

/**
 * Boot of the theme
 *
 * Thanks WPEmerge, Postlight_Headless_WP
 */

if (!defined('ABSPATH')) {
	exit;
}


// Loading Core modifications.
require_once 'app/core/core.php';


// Register hooks.
require_once  'app/hooks.php';

add_action(
	'after_setup_theme',
	function () {
		//Load textdomain.
		load_theme_textdomain('app', '/languages');

		//Register theme support.
		require_once  'app/setup/theme-support.php';

		// Register menu locations.
		require_once 'app/setup/menus.php';
	}
);

add_action(
	'init',
	function () {
		// Register post types.
		require_once 'app/setup/post-types.php';

		// Register taxonomies.
		require_once 'app/setup/taxonomies.php';
	}
);


// Register All custom API.
foreach (glob(get_template_directory() . "/app/api/*.php") as $filename) {
	require_once $filename;
}


// (Optional) Register Carbon Fields.
// require_once  'app/carbon-fields.php';

add_action('template_redirect', function () {
    $frontend_url = defined('APP_FRONTEND') ? APP_FRONTEND : 'http://localhost:3000';
    $is_graphql = defined('GRAPHQL_HTTP_REQUEST') && GRAPHQL_HTTP_REQUEST;

    if ( ! is_admin() && ! is_feed() && ! wp_is_json_request() && ! $is_graphql ) {
        $redirect_url = rtrim($frontend_url, '/');
        $request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
        $redirect_url .= $request_uri;

        wp_redirect( $redirect_url, 301 );
        exit;
    }
});
