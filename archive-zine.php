<?php

/**
 * All zines template: title, intro line, zines display as cards, pagination and call-to-action section.
 * Each cards need: image, title and author (who made the zine)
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
                    <p class="lead"><?php esc_html_e('By', 'esaa'); ?> <?php echo esc_html(esaa_field('byline')); ?></p>
                <?php endwhile; ?>
            </ul>
            <?php get_template_part('template-parts/pagination'); ?>
        <?php else : ?>
            <p>
                <?php esc_html_e('No zines at the moment. Check back soon.', 'esaa'); ?>
            </p>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>