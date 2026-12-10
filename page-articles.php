<?php

/**
 * Articles page
 *
 * @package esaa
 */

$esaa_zines     = new WP_Query(
	array(
		'post_type'      => array('zine'),
		'posts_per_page' => 4,
		'no_found_rows'  => true,
	)
);
$esaa_interviews     = new WP_Query(
	array(
		'post_type'      => array('interview'),
		'posts_per_page' => 4,
		'no_found_rows'  => true,
	)
);
$esaa_past_events     = new WP_Query(
	array(
		'post_type'      => array('past_event'),
		'posts_per_page' => 4,
		'no_found_rows'  => true,
	)
);

get_header(); ?>

<main id="main" class="articles-hub listing-page has-dots">
	<div class="container">
		<?php while (have_posts()) : ?>
			<?php the_post(); ?>
			<article <?php post_class(); ?>>
				<header class="listing-header">
					<h1 class="listing-header__title"><?php the_title(); ?></h1>
					<p class="lead listing-header__intro">Our educational zines about different topics, interview videos, and old events. <br>
						Click on a card to see details.</p>
				</header>
				<!-- Zines Section -->
				<?php if ($esaa_zines->have_posts()) : ?>
					<div class="article__section">
						<h2 id="zines-title" class="section-heading__title"><?php esc_html_e('Zines', 'esaa'); ?></h2>
						<a class="section-heading__link" href="<?php echo esc_url(esaa_page_url('articles/zines')); ?>">
							<?php esc_html_e('See all', 'esaa'); ?><span class="screen-reader-text"> <?php esc_html_e('zines', 'esaa'); ?></span>
						</a>
					</div>

					<ul class="articles__card-grid">
						<?php while ($esaa_zines->have_posts()) : ?>
							<?php $esaa_zines->the_post(); ?>
							<li><?php get_template_part('template-parts/card', 'zine'); ?></li>
						<?php endwhile; ?>
					</ul>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
				<!-- Interviews Section -->
				<?php if ($esaa_interviews->have_posts()) : ?>
					<div class="article__section">
						<h2 id="interviews-title" class="section-heading__title"><?php esc_html_e('Interviews', 'esaa'); ?></h2>
						<a class="section-heading__link" href="<?php echo esc_url(esaa_page_url('articles/interviews')); ?>">
							<?php esc_html_e('See all', 'esaa'); ?><span class="screen-reader-text"> <?php esc_html_e('interviews', 'esaa'); ?></span>
						</a>
					</div>

					<ul class="articles__card-grid">
						<?php while ($esaa_interviews->have_posts()) : ?>
							<?php $esaa_interviews->the_post(); ?>
							<li><?php get_template_part('template-parts/card', 'zine'); ?></li>
						<?php endwhile; ?>
					</ul>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
				<!-- Past Events Section -->
				<?php if ($esaa_past_events->have_posts()) : ?>
					<div class="article__section">
						<h2 id="past-events-title" class="section-heading__title"><?php esc_html_e('Past Events', 'esaa'); ?></h2>
						<a class="section-heading__link" href="<?php echo esc_url(esaa_page_url('articles/past-events')); ?>">
							<?php esc_html_e('See all', 'esaa'); ?><span class="screen-reader-text"> <?php esc_html_e('past events', 'esaa'); ?></span>
						</a>
					</div>

					<ul class="articles__card-grid">
						<?php while ($esaa_past_events->have_posts()) : ?>
							<?php $esaa_past_events->the_post(); ?>
							<li><?php get_template_part('template-parts/card', 'zine'); ?></li>
						<?php endwhile; ?>
					</ul>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>