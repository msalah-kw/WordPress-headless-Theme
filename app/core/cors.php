<?php

/**
 * Configure CORS for Headless WordPress.
 */

add_action( 'rest_api_init', function () {
    // We don't remove rest_send_cors_headers anymore to avoid breaking core behavior.
    
    add_filter( 'rest_pre_serve_request', function ( $value ) {
        $origin = isset($_SERVER['HTTP_ORIGIN']) ? $_SERVER['HTTP_ORIGIN'] : '';
        $allowed_origin = defined('APP_FRONTEND') ? rtrim(APP_FRONTEND, '/') : 'http://localhost:3000';
        
        // Only output headers if the origin is explicitly trusted
        if ( $origin === $allowed_origin ) {
            header( 'Access-Control-Allow-Origin: ' . $origin );
            header( 'Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS' );
            header( 'Access-Control-Allow-Credentials: true' );
            header( 'Access-Control-Allow-Headers: Authorization, Content-Type, woocommerce-session, x-wc-store-api-nonce' );
            header( 'Access-Control-Expose-Headers: X-WP-Total, X-WP-TotalPages, Link, woocommerce-session, x-wc-store-api-nonce' );
        }
        
        return $value;
    } );
}, 15 );
