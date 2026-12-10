<?php
/**
 * Events page: upcoming events only, soonest first, 12 per page (the query is in inc/queries.php). Hi-Fi: Figma,
 * "Hi-Fi Prototype" page, frames "Events Page" (1440) and "Events" (320). Styles: assets/css/pages/archive-event.css.
 *
 * @package esaa
 */

get_header(); ?>

<main id="main" class="events-page listing-page has-dots">
	<div class="container">
		<header class="listing-header">
			<h1 class="listing-header__title events-page__title"><?php post_type_archive_title(); ?></h1>
			<?php esaa_the_archive_intro( 'event' ); ?>
		</header>

		<?php if ( have_posts() ) : ?>
			<ul class="card-grid events-page__grid">
				<?php while ( have_posts() ) : ?>
					<?php the_post(); ?>
					<li><?php get_template_part( 'template-parts/card', 'event', array( 'heading_level' => 2 ) ); ?></li>
				<?php endwhile; ?>
			</ul>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php else : ?>
			<p class="events-page__empty">
				<?php esc_html_e( 'No upcoming events right now. Check back soon, or read about what we have done in', 'esaa' ); ?>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'past_event' ) ); ?>"><?php esc_html_e( 'Past Events', 'esaa' ); ?></a>.
			</p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
