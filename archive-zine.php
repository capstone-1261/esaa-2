<?php

/**
 * All zines template: title, intro line, zines display as cards, pagination and call-to-action section.
 * Each cards need: image, title and author (who made the zine)
 *
 * @package esaa
 */

get_header(); ?>

<main id="main" class="has-dots">
    <div class="container listing-page articles-archive">
        <header class="listing-header">
            <h1 class="listing-header__title"><?php post_type_archive_title(); ?></h1>
            <?php esaa_the_archive_intro(); ?>
        </header>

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
    <?php get_template_part('template-parts/cta'); ?>
</main>

<?php get_footer(); ?>