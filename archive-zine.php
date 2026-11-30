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
            <ul class="articles__card-grid">
                <?php while (have_posts()) : ?>
                    <?php the_post(); ?>
                    <li>
                        <article class="articles__card">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('medium_large', array('alt' => '')); ?>
                            <?php endif; ?>
                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p><?php esc_html_e('By', 'esaa'); ?> <?php echo esc_html(esaa_field('byline')); ?></p>
                        </article>
                    </li>
                <?php endwhile; ?>
            </ul>
            <?php get_template_part('template-parts/pagination'); ?>
        <?php else : ?>
            <p>
                <?php esc_html_e('No zines at the moment. Check back soon.', 'esaa'); ?>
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