<?php

/**
 * Template Name: About Us
 *
 * About Us page (/about-us/): the page's own content, then the Meet Our Execs section.
 * Execs are added in wp-admin under Execs; the Order box sets the order they appear in.
 *
 * @package esaa
 */

$about_hero_image   = esaa_field('about_image');
$esaa_mission_image = esaa_field('mission_image');

get_header(); ?>

<main id="main">
	<section class="about-intro has-dots">
		<div class="container">
			<?php while (have_posts()) : ?>
				<?php the_post(); ?>
				<article <?php post_class('about__intro'); ?>>
					<h1><?php the_title(); ?></h1>

					<?php if ($about_hero_image) : ?>
						<figure class="about__media">
							<?php
							echo wp_get_attachment_image(
								$about_hero_image,
								'large',
								false,
								array(
									'class'         => 'about__image',
									'sizes'         => '(min-width: 90em) 1200px, 100vw',
									'loading'       => 'eager',
									'fetchpriority' => 'high',
								)
							);
							?>
						</figure>
					<?php endif; ?>

					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>
		</div>
	</section>
	<section class="mission what_we_stand_for has-dots" aria-labelledby="mission-title">
		<div class="container about__mission__inner">
			<h2 id="mission-title" class="about__title"><?php echo esc_html(esaa_field_or('mission_heading', __('What We Stand For', 'esaa'))); ?></h2>

			<div class="mission__body mission__body--wide-image">
				<?php if ($esaa_mission_image) : ?>
					<figure class="mission__media">
						<?php
						echo wp_get_attachment_image(
							$esaa_mission_image,
							'large',
							false,
							array(
								'class' => 'mission__image',
								'sizes' => '(min-width: 90em) 700px, (min-width: 60em) 55vw, 100vw',
							)
						);
						?>
					</figure>
				<?php endif; ?>

				<div class="mission__tiles">
					<div class="tile">
						<h3 class="tile__title"><?php esc_html_e('Our Mission', 'esaa'); ?></h3>
						<?php
						$esaa_mission = esaa_field_or('our_mission', __('We believe that despite being a point of contention, students\' voices and opinions are often left out of discussions, and we strive to change that.', 'esaa'));
						echo wp_kses_post(wpautop(esc_html($esaa_mission)));
						?>
					</div>
					<div class="tile tile--gold">
						<h3 class="tile__title"><?php esc_html_e('Our Vision', 'esaa'); ?></h3>
						<?php
						$esaa_vision = esaa_field_or('our_vision', __("To create a community where students and young people in Edmonton can freely express themselves, share their problems, support each other, and advocate together for a brighter future.", 'esaa'));
						echo wp_kses_post(wpautop(esc_html($esaa_vision)));
						?>
					</div>
					<?php
					esaa_the_button(
						esaa_field('mission_link'),
						array(
							'url'   => esaa_page_url('contact-us'),
							'title' => __('Contact ESAA', 'esaa'),
						)
					);
					?>
				</div>
			</div>
		</div>
	</section>

	<section class="mission has-dots" aria-labelledby="what-we-do-title">
		<div class="container">
			<h2 id="what-we-do-title" class="about__title what_we_do__title"><?php echo esc_html(esaa_field_or('what_we_do_heading', __('What we do', 'esaa'))); ?></h2>

			<div class="mission__body mission__body--wide-intro">
				<div class="tile main__tile">
					<?php
					$esaa_what_we_do = esaa_field_or('what_we_do', __('The Edmonton Students Advocacy Association is a youth-led organization dedicated to amplifying student voices and creating meaningful change across Edmonton.
					
					ESAA gives students a platform to advocate for issues that matter to them, connect with decision-makers, and take action in their communities. Through events, campaigns, advocacy and partnerships, we work to make sure young people aren\'t just heard. They\'re included in the conversations and decisions that shape their future.
					
					Our work has lived on Instagram. This student-made site brings our zines, resources, student art, photography, videos and contacts together so other advocates and organizations can use them.', 'esaa'));
					echo wp_kses_post(wpautop(esc_html($esaa_what_we_do)));
					?>
				</div>

				<div class="mission__tiles what__we__do__tiles">
					<?php
					$esaa_what_we_do_tiles = array(
						array(
							'slug'     => 'demonstrations',
							'modifier' => 'tile--orange',
							'title'    => __('Demonstrations', 'esaa'),
							'field'    => 'demonstration',
							'fallback' => __('A kind of protest event where we stand together to show support, opinions, or disagreements towards something or someone. Our demonstrations also include marches and rallies, where everyone gathers in one place and walks out together.', 'esaa'),
						),
						array(
							'slug'     => 'advocacy',
							'modifier' => 'tile--blue',
							'title'    => __('Advocacy', 'esaa'),
							'field'    => 'advocacy',
							'fallback' => __('Any action that pleads, supports, defends, or speaks for other people or on behalf of a cause is advocacy. This can include media campaigns, public speaking, commissioning and publishing research.', 'esaa'),
						),
						array(
							'slug'     => 'community-events',
							'modifier' => 'tile--gold2',
							'title'    => __('Community Events', 'esaa'),
							'field'    => 'community_events',
							'fallback' => __('These are events where the general public is invited to attend with no entrance fee or participation fee required. They bring together groups of people around a shared interest, cause, or location and play an important role in sharing knowledge and building belonging.', 'esaa'),
						),
						array(
							'slug'     => 'student-art-showcases',
							'modifier' => 'tile--blue-light',
							'title'    => __('Student Art Showcases', 'esaa'),
							'field'    => 'student_art_showcases',
							'fallback' => __('Events that provide a space for students to display their artworks to the public, celebrating their achievements, and gaining recognition for their artistic abilities. These events can help young people prepare for the future, where innovation and artistic thinking are highly valued.', 'esaa'),
						),
					);

					foreach ($esaa_what_we_do_tiles as $esaa_tile) :
						$esaa_panel_id = 'what-we-do-' . $esaa_tile['slug'];
					?>
						<div class="tile <?php echo esc_attr($esaa_tile['modifier']); ?>">
							<h3 class="tile__title">
								<button type="button" class="tile__toggle" aria-expanded="false" aria-controls="<?php echo esc_attr($esaa_panel_id); ?>">
									<span><?php echo esc_html($esaa_tile['title']); ?></span>
									<?php esaa_icon('chevron-down'); ?>
								</button>
							</h3>
							<div class="tile__panel" id="<?php echo esc_attr($esaa_panel_id); ?>">
								<div class="tile__panel-inner">
									<?php echo wp_kses_post(wpautop(esc_html(esaa_field_or($esaa_tile['field'], $esaa_tile['fallback'])))); ?>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="about-execs meet__execs has-dots">
		<div class="container">
			<?php
			$esaa_execs = new WP_Query(
				array(
					'post_type'      => 'exec',
					'posts_per_page' => 50,
					'orderby'        => array(
						'menu_order' => 'ASC',
						'title'      => 'ASC',
					),
					'no_found_rows'  => true,
				)
			);
			?>
			<?php if ($esaa_execs->have_posts()) : ?>
				<section class="execs" aria-labelledby="execs-title">
					<h2 id="execs-title" class="about__title"><?php echo esc_html(esaa_field_or('execs_heading', __('Meet Our Execs', 'esaa'))); ?></h2>
					<ul class="exec-list">
						<?php while ($esaa_execs->have_posts()) : ?>
							<?php $esaa_execs->the_post(); ?>
							<li><?php get_template_part('template-parts/card', 'exec'); ?></li>
						<?php endwhile; ?>
					</ul>
				</section>
				<?php wp_reset_postdata(); ?>
			<?php endif; ?>
		</div>
	</section>

	<?php get_template_part('template-parts/cta'); ?>
</main>

<?php get_footer(); ?>