<?php get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main" role="main">

        <!-- Hero Section -->
        <section id="hero" class="bg-cover bg-center h-screen" style="background-image: url('<?php echo esc_url(get_theme_mod('hero_background_image', 'https://placehold.co/1920x1080')); ?>');">
            <div class="container mx-auto h-full flex items-center">
                <div class="text-white max-w-lg px-4">
                    <h1 class="text-5xl font-bold mb-4"><?php echo esc_html(get_theme_mod('hero_headline', 'Innovate, Create, Elevate')); ?></h1>
                    <p class="text-xl mb-6"><?php echo wp_kses_post(get_theme_mod('hero_subheadline', 'We deliver cutting-edge technology solutions...')); ?></p>
                    <a href="#contact" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded"><?php echo esc_html(get_theme_mod('hero_button_text', 'Get in Touch')); ?></a>
                </div>
            </div>
        </section>

        <!-- About Us Section -->
        <section id="about" class="py-20">
            <div class="container mx-auto px-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
                    <div>
                        <h2 class="text-4xl font-bold text-gray-800 mb-4"><?php echo esc_html(get_theme_mod('about_title', 'About Us')); ?></h2>
                        <p class="text-gray-600 mb-4"><?php echo wp_kses_post(get_theme_mod('about_content', 'Lorem ipsum dolor sit amet...')); ?></p>
                    </div>
                    <div>
                        <img src="<?php echo esc_url(get_theme_mod('about_image', 'https://placehold.co/600x400')); ?>" alt="About Us Image" class="rounded-lg shadow-lg">
                    </div>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section id="services" class="py-20 bg-gray-50">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-4xl font-bold text-gray-800 mb-12"><?php echo esc_html(get_theme_mod('services_title', 'Our Services')); ?></h2>

                <!-- Service Groups -->
                <div class="space-y-16">

                    <!-- Group 1: Phát triển Website -->
                    <div>
                        <h3 class="text-3xl font-bold text-gray-700 mb-8">Phát triển Website</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                                <img src="https://placehold.co/80x80/3498db/ffffff?text=Icon" alt="Service Icon" class="mx-auto mb-4">
                                <h4 class="text-xl font-bold mb-2">Website Design</h4>
                                <p class="text-gray-600">Creating stunning, user-friendly website designs tailored to your brand.</p>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                                <img src="https://placehold.co/80x80/3498db/ffffff?text=Icon" alt="Service Icon" class="mx-auto mb-4">
                                <h4 class="text-xl font-bold mb-2">E-commerce Solutions</h4>
                                <p class="text-gray-600">Building robust online stores to sell your products and services.</p>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                               <img src="https://placehold.co/80x80/3498db/ffffff?text=Icon" alt="Service Icon" class="mx-auto mb-4">
                                <h4 class="text-xl font-bold mb-2">WordPress Development</h4>
                                <p class="text-gray-600">Custom WordPress themes and plugins to meet your specific needs.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Group 2: Digital Marketing -->
                    <div>
                        <h3 class="text-3xl font-bold text-gray-700 mb-8">Digital Marketing</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                                <img src="https://placehold.co/80x80/2ecc71/ffffff?text=Icon" alt="Service Icon" class="mx-auto mb-4">
                                <h4 class="text-xl font-bold mb-2">SEO Optimization</h4>
                                <p class="text-gray-600">Improving your search engine ranking to attract more organic traffic.</p>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                                <img src="https://placehold.co/80x80/2ecc71/ffffff?text=Icon" alt="Service Icon" class="mx-auto mb-4">
                                <h4 class="text-xl font-bold mb-2">Social Media Marketing</h4>
                                <p class="text-gray-600">Engaging with your audience on social media platforms to build your brand.</p>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                                <img src="https://placehold.co/80x80/2ecc71/ffffff?text=Icon" alt="Service Icon" class="mx-auto mb-4">
                                <h4 class="text-xl font-bold mb-2">Content Marketing</h4>
                                <p class="text-gray-600">Creating valuable content to attract and retain a clearly defined audience.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Group 3: Giải pháp Doanh nghiệp -->
                    <div>
                        <h3 class="text-3xl font-bold text-gray-700 mb-8">Giải pháp Doanh nghiệp</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                                <img src="https://placehold.co/80x80/e74c3c/ffffff?text=Icon" alt="Service Icon" class="mx-auto mb-4">
                                <h4 class="text-xl font-bold mb-2">CRM Integration</h4>
                                <p class="text-gray-600">Integrating CRM systems to streamline your business processes.</p>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                                <img src="https://placehold.co/80x80/e74c3c/ffffff?text=Icon" alt="Service Icon" class="mx-auto mb-4">
                                <h4 class="text-xl font-bold mb-2">Cloud Solutions</h4>
                                <p class="text-gray-600">Leveraging the power of the cloud to improve scalability and efficiency.</p>
                            </div>
                            <div class="bg-white p-6 rounded-lg shadow-lg">
                                <img src="https://placehold.co/80x80/e74c3c/ffffff?text=Icon" alt="Service Icon" class="mx-auto mb-4">
                                <h4 class="text-xl font-bold mb-2">IT Consulting</h4>
                                <p class="text-gray-600">Providing expert advice to help you make the right technology decisions.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- Testimonials Section -->
        <section id="testimonials" class="py-20">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-4xl font-bold text-gray-800 mb-12"><?php echo esc_html(get_theme_mod('testimonials_title', 'What Our Clients Say')); ?></h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 text-left">

                    <!-- Testimonial 1 -->
                    <div class="bg-white p-8 rounded-lg shadow-lg">
                        <p class="text-gray-600 mb-4 italic">"The team delivered a high-quality product on time and on budget. Their attention to detail and commitment to excellence is unparalleled."</p>
                        <p class="font-bold text-gray-800">John Doe</p>
                        <p class="text-sm text-gray-500">CEO, InnoTech</p>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="bg-white p-8 rounded-lg shadow-lg">
                        <p class="text-gray-600 mb-4 italic">"Working with them was a breeze. They understood our vision and brought it to life with incredible skill and creativity."</p>
                        <p class="font-bold text-gray-800">Jane Smith</p>
                        <p class="text-sm text-gray-500">Marketing Director, FutureCorp</p>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="bg-white p-8 rounded-lg shadow-lg">
                        <p class="text-gray-600 mb-4 italic">"Their digital marketing strategies have significantly boosted our online presence and lead generation. Highly recommended!"</p>
                        <p class="font-bold text-gray-800">Samuel Green</p>
                        <p class="text-sm text-gray-500">Founder, StartUp Solutions</p>
                    </div>

                </div>
            </div>
        </section>
        <!-- Recent Posts Section -->
        <section id="blog" class="py-20 bg-gray-50">
            <div class="container mx-auto px-4 text-center">
                <h2 class="text-4xl font-bold text-gray-800 mb-12"><?php echo esc_html(get_theme_mod('recent_posts_title', 'Recent Blog Posts')); ?></h2>

                <div class="relative w-full max-w-4xl mx-auto overflow-hidden">
                    <div id="post-slider" class="flex transition-transform duration-500 ease-in-out">
                        <?php
                        $recent_posts = new WP_Query(array(
                            'posts_per_page' => 6,
                            'post_status'    => 'publish',
                            'ignore_sticky_posts' => 1,
                        ));

                        if ($recent_posts->have_posts()) :
                            while ($recent_posts->have_posts()) : $recent_posts->the_post();
                        ?>
                                <div class="w-full flex-shrink-0 p-4">
                                    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <a href="<?php the_permalink(); ?>">
                                                <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-48 object-cover']); ?>
                                            </a>
                                        <?php else : ?>
                                            <a href="<?php the_permalink(); ?>">
                                                <img src="https://placehold.co/600x400" alt="Placeholder Image" class="w-full h-48 object-cover">
                                            </a>
                                        <?php endif; ?>
                                        <div class="p-6 text-left">
                                            <h3 class="text-xl font-bold mb-2"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                            <div class="text-gray-600">
                                                <?php the_excerpt(); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                        <?php
                            endwhile;
                            wp_reset_postdata();
                        else :
                            echo '<p>No recent posts found.</p>';
                        endif;
                        ?>
                    </div>
                </div>

                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>" class="mt-8 inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-6 rounded">View All Posts</a>
            </div>
        </section>
        <!-- Contact Form Section -->
        <section id="contact" class="py-20">
            <div class="container mx-auto px-4">
                <h2 class="text-4xl font-bold text-gray-800 text-center mb-12"><?php echo esc_html(get_theme_mod('contact_title', 'Contact Us')); ?></h2>
                <div class="max-w-3xl mx-auto">
                    <?php
                    // Placeholder for Contact Form 7.
                    // The user should replace '[contact-form-7 id="your-id" title="Contact form 1"]' with their actual shortcode.
                    echo do_shortcode('[contact-form-7 id="123" title="Contact form 1"]');
                    ?>
                </div>
            </div>
        </section>
    </main>
</div>

<?php get_footer(); ?>
