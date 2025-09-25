<?php get_header(); ?>

<div class="container mx-auto px-4 py-16">
    <div id="primary" class="content-area">
        <main id="main" class="site-main max-w-4xl mx-auto" role="main">

            <?php
            // Start the loop.
            while (have_posts()) : the_post();
            ?>

                <article id="post-<?php the_ID(); ?>" <?php post_class('bg-white rounded-lg shadow-lg overflow-hidden'); ?>>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumbnail">
                            <?php the_post_thumbnail('full', ['class' => 'w-full h-auto object-cover']); ?>
                        </div>
                    <?php endif; ?>

                    <header class="entry-header p-6 md:p-8 text-center">
                        <?php the_title('<h1 class="entry-title text-4xl md:text-5xl font-bold text-gray-800">', '</h1>'); ?>
                        <div class="entry-meta text-gray-500 mt-4">
                            <span class="posted-on"><?php echo get_the_date(); ?></span>
                            <span class="byline"> by <?php the_author_posts_link(); ?></span>
                        </div>
                    </header>

                    <div class="entry-content p-6 md:p-8 prose lg:prose-xl max-w-none">
                        <?php
                        the_content();

                        wp_link_pages(array(
                            'before'      => '<div class="page-links">' . __('Pages:', 'tech-company-theme'),
                            'after'       => '</div>',
                            'link_before' => '<span class="page-number">',
                            'link_after'  => '</span>',
                        ));
                        ?>
                    </div>

                </article>

                <?php
                // If comments are open or there is at least one comment, load up the comment template.
                if (comments_open() || get_comments_number()) {
                    comments_template();
                }

            endwhile; // End of the loop.
            ?>

        </main>
    </div>
</div>

<?php get_footer(); ?>
