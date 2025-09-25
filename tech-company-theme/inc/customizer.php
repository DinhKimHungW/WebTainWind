<?php
/**
 * Tech Company Theme Customizer
 *
 * @package Tech_Company_Theme
 */

function tech_company_customize_register($wp_customize) {
    // Add Homepage Settings Panel
    $wp_customize->add_panel('homepage_settings', array(
        'title'       => __('Homepage Settings', 'tech-company-theme'),
        'description' => 'Settings for the homepage sections',
        'priority'    => 130,
    ));

    // --- Hero Section ---
    $wp_customize->add_section('hero_section', array(
        'title'    => __('Hero Section', 'tech-company-theme'),
        'panel'    => 'homepage_settings',
        'priority' => 10,
    ));

    // Headline
    $wp_customize->add_setting('hero_headline', array(
        'default'   => 'Innovate, Create, Elevate',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_headline_control', array(
        'label'    => __('Headline', 'tech-company-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_headline',
        'type'     => 'text',
    ));

    // Sub-headline
    $wp_customize->add_setting('hero_subheadline', array(
        'default'   => 'We deliver cutting-edge technology solutions that drive business growth and success.',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('hero_subheadline_control', array(
        'label'    => __('Sub-headline', 'tech-company-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_subheadline',
        'type'     => 'textarea',
    ));

    // Button Text
    $wp_customize->add_setting('hero_button_text', array(
        'default'   => 'Get in Touch',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('hero_button_text_control', array(
        'label'    => __('Button Text', 'tech-company-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_button_text',
        'type'     => 'text',
    ));

    // Background Image
    $wp_customize->add_setting('hero_background_image', array(
        'default'   => 'https://placehold.co/1920x1080',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'hero_background_image_control', array(
        'label'    => __('Background Image', 'tech-company-theme'),
        'section'  => 'hero_section',
        'settings' => 'hero_background_image',
    )));


    // --- About Us Section ---
    $wp_customize->add_section('about_section', array(
        'title'    => __('About Us Section', 'tech-company-theme'),
        'panel'    => 'homepage_settings',
        'priority' => 20,
    ));

    // Title
    $wp_customize->add_setting('about_title', array(
        'default'   => 'About Us',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('about_title_control', array(
        'label'    => __('Title', 'tech-company-theme'),
        'section'  => 'about_section',
        'settings' => 'about_title',
        'type'     => 'text',
    ));

    // Content
    $wp_customize->add_setting('about_content', array(
        'default'   => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed-lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed-lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed-lorem ipsum dolor sit amet, consectetur adipiscing elit.',
        'sanitize_callback' => 'wp_kses_post',
    ));
    $wp_customize->add_control('about_content_control', array(
        'label'    => __('Content', 'tech-company-theme'),
        'section'  => 'about_section',
        'settings' => 'about_content',
        'type'     => 'textarea',
    ));

    // Image
    $wp_customize->add_setting('about_image', array(
        'default'   => 'https://placehold.co/600x400',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'about_image_control', array(
        'label'    => __('Image', 'tech-company-theme'),
        'section'  => 'about_section',
        'settings' => 'about_image',
    )));

}
add_action('customize_register', 'tech_company_customize_register');

    // --- Services Section ---
    $wp_customize->add_section('services_section', array(
        'title'    => __('Services Section', 'tech-company-theme'),
        'panel'    => 'homepage_settings',
        'priority' => 30,
    ));

    // Title
    $wp_customize->add_setting('services_title', array(
        'default'   => 'Our Services',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('services_title_control', array(
        'label'    => __('Title', 'tech-company-theme'),
        'section'  => 'services_section',
        'settings' => 'services_title',
        'type'     => 'text',
    ));

    // --- Testimonials Section ---
    $wp_customize->add_section('testimonials_section', array(
        'title'    => __('Testimonials Section', 'tech-company-theme'),
        'panel'    => 'homepage_settings',
        'priority' => 40,
    ));

    // Title
    $wp_customize->add_setting('testimonials_title', array(
        'default'   => 'What Our Clients Say',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('testimonials_title_control', array(
        'label'    => __('Title', 'tech-company-theme'),
        'section'  => 'testimonials_section',
        'settings' => 'testimonials_title',
        'type'     => 'text',
    ));

    // --- Recent Posts Section ---
    $wp_customize->add_section('recent_posts_section', array(
        'title'    => __('Recent Posts Section', 'tech-company-theme'),
        'panel'    => 'homepage_settings',
        'priority' => 50,
    ));

    // Title
    $wp_customize->add_setting('recent_posts_title', array(
        'default'   => 'Recent Blog Posts',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('recent_posts_title_control', array(
        'label'    => __('Title', 'tech-company-theme'),
        'section'  => 'recent_posts_section',
        'settings' => 'recent_posts_title',
        'type'     => 'text',
    ));

    // --- Contact Section ---
    $wp_customize->add_section('contact_section', array(
        'title'    => __('Contact Section', 'tech-company-theme'),
        'panel'    => 'homepage_settings',
        'priority' => 60,
    ));

    // Title
    $wp_customize->add_setting('contact_title', array(
        'default'   => 'Contact Us',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('contact_title_control', array(
        'label'    => __('Title', 'tech-company-theme'),
        'section'  => 'contact_section',
        'settings' => 'contact_title',
        'type'     => 'text',
    ));
