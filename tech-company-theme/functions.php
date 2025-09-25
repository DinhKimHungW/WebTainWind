<?php
// Theme setup
function tech_company_theme_setup() {
    add_theme_support('automatic-feed-links');
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'tech-company-theme'),
    ));
}
add_action('after_setup_theme', 'tech_company_theme_setup');

// Enqueue scripts and styles
function tech_company_theme_scripts() {
    // Enqueue the main theme stylesheet (style.css)
    wp_enqueue_style('tech-company-theme-style', get_stylesheet_uri());

    // Enqueue the compiled Tailwind CSS
    wp_enqueue_style('tech-company-tailwind-style', get_template_directory_uri() . '/dist/output.css');
}
add_action('wp_enqueue_scripts', 'tech_company_theme_scripts');
?>

// Load customizer settings
require get_template_directory() . '/inc/customizer.php';

// Enqueue custom JavaScript for the slider
function tech_company_custom_scripts() {
    wp_enqueue_script('tech-company-main-js', get_template_directory_uri() . '/dist/js/main.min.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'tech_company_custom_scripts');
