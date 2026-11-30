<?php

/**
 * Events page for upcoming events only, soonest first. The query is in inc/queries.php.
 *
 * @package esaa
 */

get_header(); ?>

<main id="main">
	<div class="container">
		<h1><?php post_type_archive_title(); ?></h1>
		<?php esaa_the_archive_intro(); ?>

		<?php if (have_posts()) : ?>
			<ul class="card-grid">
				<?php while (have_posts()) : ?>
					<?php the_post(); ?>
					<li><?php get_template_part('template-parts/card', 'event', array('heading_level' => 2)); ?></li>
					<li>
						<p class="lead"><?php $post_date = get_the_date('F j, Y');
										echo $post_date; ?> - <?php esc_html_e('', 'esaa'); ?> <?php echo esc_html(esaa_field('byline')); ?></p>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php get_template_part('template-parts/pagination'); ?>
		<?php else : ?>
			<p>
				<?php esc_html_e('No past events right now. Check back soon, or check out our upcoming events:', 'esaa'); ?>
				<a href="<?php echo esc_url(get_post_type_archive_link('event')); ?>"><?php esc_html_e('Upcoming Events', 'esaa'); ?></a>.
			</p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>