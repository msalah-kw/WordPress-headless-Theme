<?php

/**
 * Configure CORS for Headless WordPress.
 */

add_action( 'rest_api_init', function () {
    // We don't remove rest_send_cors_headers anymore to avoid breaking core behavior.
    
    add_filter( 'rest_pre_serve_request', function ( $value ) {
        // Fix the old JS-like syntax (APP_ORIGIN || '*') which evaluates to boolean true in PHP
        $origin = defined('APP_ORIGIN') ? APP_ORIGIN : '*';
        
        header( 'Access-Control-Allow-Origin: ' . $origin );
        header( 'Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS' );
        header( 'Access-Control-Allow-Credentials: true' );
        header( 'Access-Control-Expose-Headers: X-WP-Total, X-WP-TotalPages, Link' );
        
        return $value;
    } );
}, 15 );
