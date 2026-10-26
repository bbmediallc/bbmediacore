<?php
// Font Awesome 7 on every front-end page (moved here from B&B Media Elementor
// Add-Ons 2.13.3). The handle stays "font-awesome-7", so a site still running
// an older Add-Ons that also loads it gets one copy, not two.

if (!defined('ABSPATH')) {
    exit;
}

function bbcore_enqueue_font_awesome() {
    wp_enqueue_style('font-awesome-7', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css', array(), '7.0.0');
}
add_action('wp_enqueue_scripts', 'bbcore_enqueue_font_awesome');
