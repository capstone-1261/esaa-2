<?php

/**
 * About Us page (/about-us/): the page's own content, then the Meet Our Execs section.
 * Execs are added in wp-admin under Execs; the Order box sets the order they appear in.
 *
 * @package esaa
 */

$about_hero_image   = esaa_field('about_image');
$esaa_mission_image = esaa_field('mission_image');

get_header(); ?>

<main id="main">
	<section class="mission has-dots" aria-labelledby="mission-title">
		<div class="container about__hero__inner">
			<h2 id="about-title" class="about__title"><?php echo esc_html(esaa_field_or('mission__heading', __('What We Stand For', 'esaa'))); ?></h2>

			<div class="mission__body">
				<?php if ($esaa_mission_image) : ?>
					<figure class="mission__media">
						<?php
						echo wp_get_attachment_image(
							$esaa_mission_image,
							'large',
							false,
							array(
								'class' => 'mission__image',
								'sizes' => '(min-width: 90em) 486px, (min-width: 60em) 34vw, 100vw',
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
							'url'   => esaa_page_url('about-us'),
							'title' => __('Learn more', 'esaa'),
						)
					);
					?>
				</div>
			</div>
		</div>
	</section>

	<section class="mission has-dots" aria-labelledby="mission-title">
		<div class="container about__hero__inner">
			<h2 id="about-title" class="about__title"><?php echo esc_html(esaa_field_or('mission__heading', __('What we do', 'esaa'))); ?></h2>

			<div class="mission__body">
				<div class="tile main__tile">
					<?php
					$esaa_what_we_do = esaa_field_or('what_we_do', __('The Edmonton Students Advocacy Association is a youth-led organization dedicated to amplifying student voices and creating meaningful change across Edmonton.
					
					ESAA gives students a platform to advocate for issues that matter to them, connect with decision-makers, and take action in their communities. Through events, campaigns, advocacy and partnerships, we work to make sure young people aren\'t just heard. They\'re included in the conversations and decisions that shape their future.
					
					Our work has lived on Instagram. This student-made site brings our zines, resources, student art, photography, videos and contacts together so other advocates and organizations can use them.', 'esaa'));
					echo wp_kses_post(wpautop(esc_html($esaa_what_we_do)));
					?>
				</div>

				<div class="mission__tiles what__we__do__tiles">
					<div class="tile tile--orange">
						<h3 class="tile__title"><?php esc_html_e('Demonstrations', 'esaa'); ?></h3>
						<?php
						$esaa_demonstration = esaa_field_or('demonstration', __('A kind of protest event where we stand together to show support, opinions, or disagreements towards something or someone. Our demonstrations also include marches and rallies, where everyone gathers in one place and walks out together.', 'esaa'));
						echo wp_kses_post(wpautop(esc_html($esaa_demonstration)));
						?>
					</div>
					<div class="tile tile--blue">
						<h3 class="tile__title"><?php esc_html_e('Advocacy', 'esaa'); ?></h3>
						<?php
						$esaa_advocacy = esaa_field_or('advocacy', __("Any action that pleads, supports, defends, or speaks for other people or on behalf of a cause is advocacy. This can include media campaigns, public speaking, commissioning and publishing research.", 'esaa'));
						echo wp_kses_post(wpautop(esc_html($esaa_advocacy)));
						?>
					</div>
					<div class="tile tile--gold2">
						<h3 class="tile__title"><?php esc_html_e('Community Events', 'esaa'); ?></h3>
						<?php
						$esaa_community = esaa_field_or('community_events', __("These are events where the general public is invited to attend with no entrance fee or participation fee required. They bring together groups of people around a shared interest, cause, or location and play an important role in sharing knowledge and building belonging.", 'esaa'));
						echo wp_kses_post(wpautop(esc_html($esaa_community)));
						?>
					</div>
					<div class="tile tile--blue-light">
						<h3 class="tile__title"><?php esc_html_e('Student Art Showcases', 'esaa'); ?></h3>
						<?php
						$esaa_student_art = esaa_field_or('student_art_showcases', __("Events that provide a space for students to display their artworks to the public, celebrating their achievements, and gaining recognition for their artistic abilities. These events can help young people prepare for the future, where innovation and artistic thinking are highly valued.", 'esaa'));
						echo wp_kses_post(wpautop(esc_html($esaa_student_art)));
						?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<section class="about-hero has-dots">
		<div class="container">
			<?php while (have_posts()) : ?>
				<?php the_post(); ?>
				<article <?php post_class(); ?>>
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
			<?php endwhile; ?>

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
					<h2 id="execs-title"><?php esc_html_e('Meet Our Execs', 'esaa'); ?></h2>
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
</main>

<?php get_footer(); ?>