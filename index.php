<?php

/**
 * Redirect frontend requests to the headless frontend app.
 */

// If frontend URL is not defined, default to a fallback
$frontend_url = defined('APP_FRONTEND') ? APP_FRONTEND : 'http://localhost:3000';

// Check if WP GraphQL is being used
$is_graphql = defined('GRAPHQL_HTTP_REQUEST') && GRAPHQL_HTTP_REQUEST;

// Only redirect if it's a typical frontend request
if ( ! is_admin() && ! is_feed() && ! wp_is_json_request() && ! $is_graphql && ! in_array( $GLOBALS['pagenow'], array( 'wp-login.php', 'wp-register.php' ) ) ) {
    $redirect_url = rtrim($frontend_url, '/');
    
    $request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '/';
    $redirect_url .= $request_uri;

    wp_redirect( $redirect_url, 301 );
    exit;
}
