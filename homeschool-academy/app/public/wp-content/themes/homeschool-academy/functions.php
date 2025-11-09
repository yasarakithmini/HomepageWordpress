<?php
/**
 * Homeschool Academy Theme Functions
 *
 * @package Homeschool_Academy
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Theme Setup
 */
function homeschool_academy_setup() {
    // Add theme support
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));
    add_theme_support('custom-logo', array(
        'height'      => 60,
        'width'       => 60,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'homeschool-academy'),
        'footer'  => __('Footer Menu', 'homeschool-academy'),
    ));
    
    // Set content width
    $GLOBALS['content_width'] = 1200;
}
add_action('after_setup_theme', 'homeschool_academy_setup');

/**
 * Enqueue Scripts and Styles
 */
function homeschool_academy_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Open+Sans:wght@400;700&display=swap',
        array(),
        null
    );
    
    // Main Stylesheet
    wp_enqueue_style(
        'homeschool-academy-style',
        get_stylesheet_uri(),
        array('google-fonts'),
        wp_get_theme()->get('Version')
    );
    
    // Main JavaScript
    wp_enqueue_script(
        'homeschool-academy-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array('jquery'),
        wp_get_theme()->get('Version'),
        true
    );
    
    // Localize script for AJAX
    wp_localize_script('homeschool-academy-main', 'hsaData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('hsa_nonce'),
    ));
}
add_action('wp_enqueue_scripts', 'homeschool_academy_scripts');

/**
 * Register Widget Areas
 */
function homeschool_academy_widgets_init() {
    register_sidebar(array(
        'name'          => __('Footer Widget Area', 'homeschool-academy'),
        'id'            => 'footer-widget-area',
        'description'   => __('Add widgets here to appear in your footer.', 'homeschool-academy'),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'homeschool_academy_widgets_init');

/**
 * Customize Excerpt Length
 */
function homeschool_academy_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'homeschool_academy_excerpt_length');

/**
 * Customize Excerpt More
 */
function homeschool_academy_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'homeschool_academy_excerpt_more');

/**
 * Add custom body classes
 */
function homeschool_academy_body_classes($classes) {
    if (is_front_page()) {
        $classes[] = 'home-page';
    }
    return $classes;
}
add_filter('body_class', 'homeschool_academy_body_classes');

/**
 * Register Custom Post Types
 */
function homeschool_academy_register_post_types() {
    // Testimonials
    register_post_type('testimonial', array(
        'labels' => array(
            'name'          => __('Testimonials', 'homeschool-academy'),
            'singular_name' => __('Testimonial', 'homeschool-academy'),
        ),
        'public'       => true,
        'has_archive'  => false,
        'supports'     => array('title', 'editor', 'thumbnail'),
        'menu_icon'    => 'dashicons-testimonial',
        'show_in_rest' => true,
    ));
    
    // Workshops
    register_post_type('workshop', array(
        'labels' => array(
            'name'          => __('Workshops', 'homeschool-academy'),
            'singular_name' => __('Workshop', 'homeschool-academy'),
        ),
        'public'       => true,
        'has_archive'  => true,
        'supports'     => array('title', 'editor', 'thumbnail', 'excerpt'),
        'menu_icon'    => 'dashicons-book',
        'show_in_rest' => true,
        'taxonomies'   => array('workshop_category'),
    ));
}
add_action('init', 'homeschool_academy_register_post_types');

/**
 * Register Custom Taxonomies
 */
function homeschool_academy_register_taxonomies() {
    register_taxonomy('workshop_category', 'workshop', array(
        'labels' => array(
            'name'          => __('Workshop Categories', 'homeschool-academy'),
            'singular_name' => __('Workshop Category', 'homeschool-academy'),
        ),
        'hierarchical' => true,
        'public'       => true,
        'show_in_rest' => true,
    ));
}
add_action('init', 'homeschool_academy_register_taxonomies');

/**
 * Handle Contact Form Submission
 */
function homeschool_academy_handle_contact_form() {
    check_ajax_referer('hsa_nonce', 'nonce');
    
    $first_name = sanitize_text_field($_POST['first_name']);
    $last_name  = sanitize_text_field($_POST['last_name']);
    $phone      = sanitize_text_field($_POST['phone']);
    $email      = sanitize_email($_POST['email']);
    $message    = sanitize_textarea_field($_POST['message']);
    
    if (empty($first_name) || empty($last_name) || empty($phone) || empty($email)) {
        wp_send_json_error(array('message' => __('Please fill in all required fields.', 'homeschool-academy')));
    }
    
    $to      = get_option('admin_email');
    $subject = __('New Contact Form Submission', 'homeschool-academy');
    $body    = sprintf(
        __("Name: %s %s\nPhone: %s\nEmail: %s\n\nMessage:\n%s", 'homeschool-academy'),
        $first_name,
        $last_name,
        $phone,
        $email,
        $message
    );
    $headers = array('Content-Type: text/plain; charset=UTF-8');
    
    $sent = wp_mail($to, $subject, $body, $headers);
    
    if ($sent) {
        wp_send_json_success(array('message' => __('Thank you! We will be in touch shortly.', 'homeschool-academy')));
    } else {
        wp_send_json_error(array('message' => __('Sorry, there was an error sending your message. Please try again.', 'homeschool-academy')));
    }
}
add_action('wp_ajax_contact_form_submit', 'homeschool_academy_handle_contact_form');
add_action('wp_ajax_nopriv_contact_form_submit', 'homeschool_academy_handle_contact_form');

