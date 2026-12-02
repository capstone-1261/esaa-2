<?php

/**
 * Events page for upcoming events only, soonest first. The query is in inc/queries.php.
 *
 * @package esaa
 */

get_header(); ?>

<main id="main" class="has-dots">
	<div class="container">
		<h1><?php post_type_archive_title(); ?></h1>
		<?php esaa_the_archive_intro(); ?>

		<?php if (have_posts()) : ?>
			<ul class="articles__card-grid">
				<?php while (have_posts()) : ?>
					<?php the_post(); ?>
					<li>
						<article class="articles__card">
							<?php if (has_post_thumbnail()) : ?>
								<?php the_post_thumbnail('medium_large', array(
									'class' => 'image',
									'alt'   => '',
									'sizes' => '(min-width: 75em) 282px, (min-width: 40em) 50vw, 100vw',
								)); ?>
							<?php else: ?>
								<div class="image image__empty"></div>
							<?php endif; ?>
							<h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
							<p><?php $post_date = get_the_date('F j, Y');
								echo $post_date; ?> - <?php esc_html_e('', 'esaa'); ?> <?php echo esc_html(esaa_field('byline')); ?></p>
						</article>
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
	<div class="contact__cta">
		<h3>Want to join us?</h3>
		<a href="<?php echo esc_url(home_url('contact-us')) ?>">Contact esaa</a>
		<p>or <a href="<?php echo esc_url(home_url('about-us')) ?>">learn more about who we are</a></p>
	</div>
</main>

<?php get_footer(); ?>