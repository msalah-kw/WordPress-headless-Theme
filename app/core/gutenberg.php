<?php

/**
 * Add Gutenberg Object to Wp-json
 */

// Cache blocks on save to avoid parsing on every API request.
add_action('save_post', function ($post_id, $post, $update) {
    if (wp_is_post_revision($post_id) || empty($post->post_content)) {
        return;
    }
    
    if (has_blocks($post->post_content)) {
        $blocks = parse_blocks($post->post_content);
        update_post_meta($post_id, '_cached_gutenberg_blocks', $blocks);
    } else {
        delete_post_meta($post_id, '_cached_gutenberg_blocks');
    }
}, 10, 3);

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
              $cached_blocks = get_post_meta($post['id'], '_cached_gutenberg_blocks', true);
              if (!empty($cached_blocks)) {
                  return $cached_blocks;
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
