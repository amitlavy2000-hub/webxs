<?php
/**
 * AccessiBot Theme Functions
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme setup
 */
function accessibot_theme_setup() {
    // Add theme support for various features
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo');
    add_theme_support('customize-selective-refresh-widgets');
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'accessibot'),
        'footer' => __('Footer Menu', 'accessibot'),
    ));
}
add_action('after_setup_theme', 'accessibot_theme_setup');

/**
 * Enqueue scripts and styles
 */
function accessibot_scripts() {
    // Enqueue Tailwind CSS fallback first
    wp_enqueue_style('tailwind-fallback', get_template_directory_uri() . '/css/tailwind-fallback.css', array(), '1.0.0');
    
    // Enqueue Tailwind CSS from CDN
    wp_enqueue_style('tailwind-css', 'https://cdn.tailwindcss.com', array('tailwind-fallback'), '3.3.0');
    
    // Enqueue theme stylesheet
    wp_enqueue_style('accessibot-style', get_stylesheet_uri(), array('tailwind-css'), '1.0.0');
    
    // Enqueue theme JavaScript
    wp_enqueue_script('accessibot-script', get_template_directory_uri() . '/js/theme.js', array('jquery'), '1.0.0', true);
    
    // Localize script for AJAX
    wp_localize_script('accessibot-script', 'accessibot_ajax', array(
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('accessibot_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'accessibot_scripts');

/**
 * Register widget areas
 */
function accessibot_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'accessibot'),
        'id'            => 'footer-widgets',
        'description'   => __('Add widgets here to appear in the footer.', 'accessibot'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'accessibot_widgets_init');

/**
 * ACF Options Page
 */
if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title' => 'AccessiBot Theme Options',
        'menu_title' => 'Theme Options',
        'menu_slug'  => 'accessibot-options',
        'capability' => 'edit_posts',
    ));
}

/**
 * Custom image sizes
 */
function accessibot_image_sizes() {
    add_image_size('hero-image', 1200, 600, true);
    add_image_size('feature-image', 400, 300, true);
    add_image_size('testimonial-avatar', 100, 100, true);
}
add_action('after_setup_theme', 'accessibot_image_sizes');

/**
 * Helper function to get ACF field with fallback
 */
function get_acf_field($field_name, $fallback = '') {
    if (function_exists('get_field')) {
        $value = get_field($field_name);
        return $value ? $value : $fallback;
    }
    return $fallback;
}

/**
 * Helper function to get ACF option field
 */
function get_acf_option($field_name, $fallback = '') {
    if (function_exists('get_field')) {
        $value = get_field($field_name, 'option');
        return $value ? $value : $fallback;
    }
    return $fallback;
}

/**
 * Custom excerpt length
 */
function accessibot_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'accessibot_excerpt_length');

/**
 * Custom excerpt more
 */
function accessibot_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'accessibot_excerpt_more');

/**
 * Add custom body classes
 */
function accessibot_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    return $classes;
}
add_filter('body_class', 'accessibot_body_classes');

/**
 * Security enhancements
 */
// Remove WordPress version from head
remove_action('wp_head', 'wp_generator');

// Remove RSD link
remove_action('wp_head', 'rsd_link');

// Remove wlwmanifest link
remove_action('wp_head', 'wlwmanifest_link');

// Remove shortlink
remove_action('wp_head', 'wp_shortlink_wp_head');

/**
 * Performance optimizations
 */
// Remove emoji scripts
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Remove unnecessary scripts
function accessibot_remove_unnecessary_scripts() {
    if (!is_admin()) {
        wp_dequeue_script('wp-embed');
    }
}
add_action('wp_footer', 'accessibot_remove_unnecessary_scripts');

/**
 * Custom post types (if needed)
 */
function accessibot_custom_post_types() {
    // Testimonials post type
    register_post_type('testimonials', array(
        'labels' => array(
            'name' => 'Testimonials',
            'singular_name' => 'Testimonial',
            'add_new' => 'Add New Testimonial',
            'add_new_item' => 'Add New Testimonial',
            'edit_item' => 'Edit Testimonial',
            'new_item' => 'New Testimonial',
            'view_item' => 'View Testimonial',
            'search_items' => 'Search Testimonials',
            'not_found' => 'No testimonials found',
            'not_found_in_trash' => 'No testimonials found in trash',
        ),
        'public' => true,
        'has_archive' => false,
        'menu_icon' => 'dashicons-format-quote',
        'supports' => array('title', 'editor', 'thumbnail'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'accessibot_custom_post_types');

/**
 * Flush rewrite rules on theme activation
 */
function accessibot_flush_rewrite_rules() {
    accessibot_custom_post_types();
    flush_rewrite_rules();
}
register_activation_hook(__FILE__, 'accessibot_flush_rewrite_rules');
