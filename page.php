<?php
/**
 * Default page template. Used by any page without its own page-{slug}.php,
 * for example the privacy policy.
 *
 * @package esaa
 */

get_header(); ?>

<main id="main" class="default-page">
	<div class="container">
		<?php while ( have_posts() ) : ?>
			<?php the_post(); ?>
			<article <?php post_class( 'default-page__article' ); ?>>
				<h1><?php the_title(); ?></h1>
				<div class="default-page__content">
					<?php the_content(); ?>
				</div>
			</article>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
