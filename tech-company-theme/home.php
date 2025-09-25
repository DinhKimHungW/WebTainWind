<?php get_header(); ?>

<div class="container mx-auto px-4 py-16">
    <header class="page-header mb-12 text-center">
        <h1 class="text-5xl font-bold text-gray-800">Blog</h1>
    </header>

    <div id="primary" class="content-area">
        <main id="main" class="site-main" role="main">

            <?php if (have_posts()) : ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    <?php
                    // Start the loop.
                    while (have_posts()) : the_post();
                    ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-lg shadow-lg overflow-hidden'); ?>>
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-48 object-cover']); ?>
                                </a>
                            <?php endif; ?>
                            <div class="p-6">
                                <header class="entry-header mb-4">
                                    <?php the_title(sprintf('<h2 class="entry-title text-2xl font-bold"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h2>'); ?>
                                </header>
                                <div class="entry-summary text-gray-600">
                                    <?php the_excerpt(); ?>
                                </div>
                                <footer class="entry-footer mt-4">
                                    <a href="<?php the_permalink(); ?>" class="text-blue-500 hover:underline">Read More</a>
                                </footer>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <?php
                // Previous/next page navigation.
                the_posts_pagination(array(
                    'prev_text' => __('&larr; Previous', 'tech-company-theme'),
                    'next_text' => __('Next &rarr;', 'tech-company-theme'),
                    'screen_reader_text' => __('Posts navigation'),
                    'before_page_number' => '<span class="meta-nav screen-reader-text">' . __('Page', 'tech-company-theme') . ' </span>',
                ));

            else :
                // If no content, include the "No posts found" template.
                get_template_part('template-parts/content', 'none');
            endif;
            ?>

        </main>
    </div>
</div>

<?php get_footer(); ?>
