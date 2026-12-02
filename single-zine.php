<?php

/**
 * Single zine page template: image, date, time, location, description, then other upcoming events.
 *
 * @package esaa
 */

get_header(); ?>

<main id="main" class="has-dots">
    <div class="container">
        <?php while (have_posts()) : ?>
            <?php the_post(); ?>
            <?php
            get_template_part(
                'template-parts/breadcrumbs',
                null,
                array('trail' => array(__('Zines', 'esaa') => get_post_type_archive_link('zine')))
            );
            ?>

            <article <?php post_class("single__post"); ?>>
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail("large"); ?>
                <?php endif; ?>

                <div class="single__content">
                    <h1><?php the_title(); ?></h1>
                    <p class="lead"><?php esc_html_e('By', 'esaa'); ?> <?php echo esc_html(esaa_field('byline')); ?></p>

                    <?php the_content(); ?>
                    <?php $esaa_pdf = esaa_field('pdf_file'); ?>
                    <?php if ($esaa_pdf) : ?>
                        <a class="download__zine" href="<?php echo esc_url(wp_get_attachment_url($esaa_pdf)); ?>" download>
                            <?php esc_html_e('Download Zine', 'esaa'); ?>
                            <span class="download__zine-size">(PDF, <?php echo esc_html(size_format(filesize(get_attached_file($esaa_pdf)))); ?>)</span>
                        </a>
                    <?php endif; ?>
                </div>
            </article>

            <hr>

            <div class="back__btn">
                <svg width="16px" height="16px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12H19M5 12L11 6M5 12L11 18" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <a href="<?php echo esc_url(get_post_type_archive_link('zine')); ?>"><?php esc_html_e('Back to Zines', 'esaa'); ?></a>
            </div>
        <?php endwhile; ?>
    </div>
    <div class="contact__cta">
        <h3>Want to join us?</h3>
        <a href="<?php echo esc_url(home_url('contact-us')) ?>">Contact esaa</a>
        <p>or <a href="<?php echo esc_url(home_url('about-us')) ?>">learn more about who we are</a></p>
    </div>
</main>

<?php get_footer(); ?>