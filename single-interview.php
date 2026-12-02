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
                array('trail' => array(__('Interviews', 'esaa') => get_post_type_archive_link('interview')))
            );
            ?>

            <article <?php post_class("single__post"); ?>>
                <div class="interview__video">
                    <?php
                    $embed_code = wp_oembed_get(esc_html(esaa_field('video_url')), array('width' => ""));

                    if ($embed_code) {
                        echo $embed_code;
                    }
                    ?>
                </div>

                <div class="single__content">
                    <h1><?php the_title(); ?></h1>

                    <?php the_content(); ?>
                </div>
            </article>

            <hr>

            <div class="back__btn">
                <svg width="16px" height="16px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M5 12H19M5 12L11 6M5 12L11 18" stroke="#000000" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                <a href="<?php echo esc_url(get_post_type_archive_link('interview')); ?>"><?php esc_html_e('Back to Interviews', 'esaa'); ?></a>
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