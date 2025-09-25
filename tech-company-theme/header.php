<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class('bg-white font-sans'); ?>>
    <header id="masthead" class="site-header sticky top-0 z-50 bg-white shadow-md">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="site-branding">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home" class="text-2xl font-bold text-gray-800">
                        TechCo
                    </a>
                </div>
                <nav id="site-navigation" class="main-navigation">
                    <?php
                    // Placeholder for navigation menu
                    // In a later step, this will be replaced with wp_nav_menu()
                    ?>
                    <ul class="flex space-x-6">
                        <li><a href="#about" class="text-gray-600 hover:text-blue-500">About</a></li>
                        <li><a href="#services" class="text-gray-600 hover:text-blue-500">Services</a></li>
                        <li><a href="#testimonials" class="text-gray-600 hover:text-blue-500">Testimonials</a></li>
                        <li><a href="#blog" class="text-gray-600 hover:text-blue-500">Blog</a></li>
                        <li><a href="#contact" class="text-gray-600 hover:text-blue-500">Contact</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <main id="content" class="site-content">
