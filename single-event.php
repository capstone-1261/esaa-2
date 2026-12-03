<?php
/**
 * Single event: breadcrumbs, title, poster, date and time, place and description, then "Other Upcoming Events".
 * Hi-Fi: Figma, "Hi-Fi Prototype" page, frames "Events Page / Detailed" (1440) and "Event Details" (320). On desktop
 * the image takes the left half and the title and details the right half; the title stays first in the HTML, so
 * phones and screen readers get it before the image. Styles: assets/css/pages/single-event.css.
 *
 * @package esaa
 */

get_header(); ?>

<main id="main">
	<?php while ( have_posts() ) : ?>
		<?php the_post(); ?>
		<?php
		$esaa_time_raw = (string) get_post_meta( get_the_ID(), 'start_time', true );
		$esaa_time     = esaa_field( 'start_time' );
		$esaa_place    = implode( ', ', array_filter( array( esaa_field( 'location_name' ), esaa_field( 'address' ) ) ) );
		$esaa_datetime = esaa_event_date( 'Y-m-d' ) . ( $esaa_time_raw ? 'T' . substr( $esaa_time_raw, 0, 5 ) : '' );
		?>
		<div class="event-page">
			<div class="container">
				<?php
				get_template_part(
					'template-parts/breadcrumbs',
					null,
					array( 'trail' => array( __( 'Events', 'esaa' ) => get_post_type_archive_link( 'event' ) ) )
				);
				?>

				<article <?php post_class( has_post_thumbnail() ? 'event-detail event-detail--has-image' : 'event-detail' ); ?>>
					<h1 class="event-detail__title"><?php the_title(); ?></h1>

					<?php if ( has_post_thumbnail() ) : ?>
						<?php
						the_post_thumbnail(
							'large',
							array(
								'class'         => 'event-detail__image',
								'loading'       => 'eager',
								'fetchpriority' => 'high',
								'sizes'         => '(min-width: 90em) 588px, (min-width: 60em) 50vw, 100vw',
							)
						);
						?>
					<?php endif; ?>

					<div class="event-detail__info">
						<ul class="event-detail__facts">
							<?php if ( esaa_event_date( 'Y-m-d' ) ) : ?>
								<li>
									<strong><?php esc_html_e( 'Date:', 'esaa' ); ?></strong>
									<time datetime="<?php echo esc_attr( $esaa_datetime ); ?>">
										<?php echo esc_html( esaa_event_date( 'F j, Y' ) ); ?><?php if ( $esaa_time ) : ?><span aria-hidden="true"> |</span> <?php echo esc_html( $esaa_time ); ?><?php endif; ?>
									</time>
								</li>
							<?php endif; ?>
							<?php if ( $esaa_place ) : ?>
								<li><strong><?php esc_html_e( 'Location:', 'esaa' ); ?></strong> <?php echo esc_html( $esaa_place ); ?></li>
							<?php endif; ?>
						</ul>

						<div class="event-detail__content">
							<?php the_content(); ?>
						</div>
					</div>
				</article>

				<p class="event-page__back">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'event' ) ); ?>"><?php esc_html_e( 'Back to Events Page', 'esaa' ); ?></a>
				</p>
			</div>
		</div>

		<?php
		$esaa_others = new WP_Query(
			esaa_upcoming_events_args(
				array(
					'posts_per_page' => 4,
					'post__not_in'   => array( get_the_ID() ),
					'no_found_rows'  => true,
				)
			)
		);
		?>
		<?php if ( $esaa_others->have_posts() ) : ?>
			<section class="other-events" aria-labelledby="other-events-title">
				<div class="container">
					<div class="section-heading">
						<h2 id="other-events-title" class="section-heading__title"><?php esc_html_e( 'Other Upcoming Events', 'esaa' ); ?></h2>
					</div>

					<ul class="card-grid">
						<?php while ( $esaa_others->have_posts() ) : ?>
							<?php $esaa_others->the_post(); ?>
							<li><?php get_template_part( 'template-parts/card', 'event' ); ?></li>
						<?php endwhile; ?>
					</ul>
				</div>
			</section>
			<?php wp_reset_postdata(); ?>
		<?php endif; ?>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>
