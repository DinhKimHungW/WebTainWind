<section class="no-results not-found text-center py-16">
	<header class="page-header">
		<h1 class="page-title text-4xl font-bold text-gray-800"><?php esc_html_e( 'Nothing Found', 'tech-company-theme' ); ?></h1>
	</header>

	<div class="page-content text-gray-600 mt-4">
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( 'Sorry, but nothing matched your search terms. Please try again with some different keywords.', 'tech-company-theme' ); ?></p>
			<?php get_search_form(); ?>
		<?php else : ?>
			<p><?php esc_html_e( 'It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'tech-company-theme' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
