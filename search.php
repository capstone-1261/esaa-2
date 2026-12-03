<?php
/**
 * Search results: "Results for "protest"", then matching events, articles and pages as cards, 12 per page (the query
 * is in inc/queries.php). Hi-Fi: Figma, "Hi-Fi Prototype" page, frames "Results" (1440 and 320).
 * Styles: assets/css/pages/search.css.
 *
 * @package esaa
 */

get_header(); ?>

<main id="main" class="search-page has-dots">
	<div class="container">
		<header class="search-page__header">
			<h1 class="search-page__title">
				<?php
				/* translators: %s: the words the visitor searched for. */
				printf( esc_html__( 'Results for “%s”', 'esaa' ), esc_html( get_search_query( false ) ) );
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<ul class="card-grid search-page__grid">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<li>
						<?php
						get_template_part(
							'template-parts/card',
							'event' === get_post_type() ? 'event' : 'article',
							array(
								'heading_level' => 2,
								'result'        => true,
							)
						);
						?>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php else : ?>
			<div class="search-page__empty">
				<p>
					<?php esc_html_e( 'Nothing matched. Try a different word, or browse', 'esaa' ); ?>
					<a href="<?php echo esc_url( get_post_type_archive_link( 'event' ) ); ?>"><?php esc_html_e( 'Events', 'esaa' ); ?></a>
					<?php esc_html_e( 'and', 'esaa' ); ?>
					<a href="<?php echo esc_url( esaa_page_url( 'articles' ) ); ?>"><?php esc_html_e( 'Articles', 'esaa' ); ?></a>.
				</p>
				<?php get_search_form( array( 'aria_label' => __( 'Search again', 'esaa' ) ) ); ?>
			</div>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
