<?php
// Keeps a link field's options (open in new window, nofollow, custom
// attributes) always visible in the Elementor editor, instead of hidden
// behind the gear icon, so "Open in new window" is harder to forget.
// Editor only; nothing changes on the live site. Moved here from B&B Media
// Elementor Add-Ons and the CountyOps Addon. A site that still has one of
// those (or the old Code Snippets snippet) just gets the same CSS twice,
// which is harmless.

if (!defined('ABSPATH')) {
    exit;
}

function bbcore_elementor_link_options_open() {
    wp_add_inline_style(
        'elementor-editor',
        '.elementor-control-url-more-options {
            display: block !important;
            visibility: visible !important;
            opacity: 1 !important;
            height: auto !important;
        }'
    );
}
add_action('elementor/editor/after_enqueue_styles', 'bbcore_elementor_link_options_open');
