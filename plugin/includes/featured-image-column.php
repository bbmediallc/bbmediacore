<?php
// Featured image thumbnail column on the Pages list (moved here from B&B Media
// Elementor Add-Ons 2.13.4). A site still running an older Add-Ons already has
// its "bbea_thumb" column, so this one stays out of the way there.

if (!defined('ABSPATH')) {
    exit;
}

function bbcore_featured_image_columns($columns) {
    if (isset($columns['bbea_thumb'])) {
        return $columns;
    }
    $label = '<span class="screen-reader-text">Featured Image</span>';
    $new = array();
    foreach ($columns as $key => $title) {
        $new[$key] = $title;
        if ('cb' === $key) {
            $new['bbcore_thumb'] = $label;
        }
    }
    if (!isset($new['bbcore_thumb'])) {
        $new = array('bbcore_thumb' => $label) + $new;
    }
    return $new;
}
add_filter('manage_page_posts_columns', 'bbcore_featured_image_columns', 20);

function bbcore_featured_image_column($column, $post_id) {
    if ('bbcore_thumb' !== $column) {
        return;
    }
    $thumb_id = get_post_thumbnail_id($post_id);
    if ($thumb_id) {
        echo wp_get_attachment_image($thumb_id, array(80, 80), false, array('class' => 'bbcore-thumb', 'alt' => '', 'loading' => 'lazy'));
        return;
    }
    echo '<span class="bbcore-thumb bbcore-thumb--empty" title="No featured image"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 19V5a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2zM8.5 13.5l2.5 3 3.5-4.5 4.5 6H5l3.5-4.5zM8 9.5A1.5 1.5 0 1 1 8 6.5a1.5 1.5 0 0 1 0 3z"/></svg><span class="screen-reader-text">No featured image</span></span>';
}
add_action('manage_page_posts_custom_column', 'bbcore_featured_image_column', 10, 2);

function bbcore_featured_image_column_styles() {
    $screen = get_current_screen();
    if (!$screen || 'page' !== $screen->post_type) {
        return;
    }
    echo '<style>
        .wp-list-table .column-bbcore_thumb { width: 52px; }
        .wp-list-table .bbcore-thumb { display: block; width: 40px; height: 40px; object-fit: cover; border-radius: 3px; }
        .wp-list-table .bbcore-thumb--empty { display: flex; align-items: center; justify-content: center; background: #f0f0f1; border: 1px solid #dcdcde; box-sizing: border-box; }
        .wp-list-table .bbcore-thumb--empty svg { width: 20px; height: 20px; fill: #a7aaad; }
    </style>';
}
add_action('admin_head-edit.php', 'bbcore_featured_image_column_styles');
