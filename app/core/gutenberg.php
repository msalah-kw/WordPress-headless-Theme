<?php

/**
 * Add Gutenberg Object to Wp-json
 */

add_action(
  'rest_api_init',
  function () {
    if (!function_exists('use_block_editor_for_post_type')) {
      require_once ABSPATH . 'wp-admin/includes/post.php';
    }
    
    // Surface all Gutenberg blocks in the WordPress REST API
    $post_types = get_post_types_by_support(['editor']);
    foreach ($post_types as $post_type) {
      if (use_block_editor_for_post_type($post_type)) {
        register_rest_field(
          $post_type,
          'blocks',
          [
            'get_callback' => function (array $post) {
              $allPostData = get_post($post['id']);
              if (empty($allPostData) || empty($allPostData->post_content)) {
                  return [];
              }
              // Only parse if it actually has blocks to avoid unnecessary processing
              if (has_blocks($allPostData->post_content)) {
                  return parse_blocks($allPostData->post_content);
              }
              return [];
            },
            'schema' => null,
          ]
        );
      }
    }
  }
);
