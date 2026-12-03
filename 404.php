<?php
/**
 * Page not found. There's no Figma frame for it, so it's built from the site's own pieces: the gold dotted paper of
 * the listing pages, a paper note with "404", the title, a search form and links to the main pages.
 * WordPress sends the 404 status itself. Styles: assets/css/pages/404.css.
 *
 * @package esaa
 */

get_header(); ?>

<main id="main" class="not-found has-dots">
	<div class="container not-found__inner">
		<p class="tile not-found__code" aria-hidden="true">404</p>

		<div class="not-found__content">
			<h1 class="not-found__title"><?php esc_html_e( 'Page not found', 'esaa' ); ?></h1>
			<p class="not-found__text"><?php esc_html_e( 'This page may have moved, or the link might have a typo. Try a search, or go to one of the pages below.', 'esaa' ); ?></p>

			<?php get_search_form( array( 'aria_label' => __( 'Search the site', 'esaa' ) ) ); ?>

			<ul class="not-found__links">
				<li><a class="button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'esaa' ); ?></a></li>
				<li><a href="<?php echo esc_url( get_post_type_archive_link( 'event' ) ); ?>"><?php esc_html_e( 'Upcoming Events', 'esaa' ); ?></a></li>
				<li><a href="<?php echo esc_url( esaa_page_url( 'articles' ) ); ?>"><?php esc_html_e( 'Articles', 'esaa' ); ?></a></li>
				<li><a href="<?php echo esc_url( esaa_page_url( 'contact-us' ) ); ?>"><?php esc_html_e( 'Contact Us', 'esaa' ); ?></a></li>
			</ul>
		</div>
	</div>
</main>

<?php get_footer(); ?>
