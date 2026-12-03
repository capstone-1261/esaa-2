<?php
/**
 * Event card: poster, title (the only link; it covers the whole card), then one line with the date, start time and
 * place, for example "Nov 21, 2:00 PM, Legislature Grounds". Styles: .card in assets/css/components.css.
 * Load inside the loop with get_template_part( 'template-parts/card', 'event', array( 'heading_level' => 2 ) ).
 * Add 'result' => true in search results: the tape gives way to an "Event" label like the article cards, so mixed
 * results all say what they are, and a short summary and "Learn more" follow the date.
 *
 * @package esaa
 */

$esaa_level  = (int) ( $args['heading_level'] ?? 3 );
$esaa_result = ! empty( $args['result'] );
$esaa_extra  = array_filter( array( esaa_field( 'start_time' ), esaa_field( 'location_name' ) ) );
?>
<article class="card card--event<?php echo $esaa_result ? ' card--result' : ''; ?>">
	<div class="card__media">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php
			// The poster repeats the title and date, so screen readers skip it (empty alt).
			the_post_thumbnail(
				'medium_large',
				array(
					'class' => 'card__image',
					'alt'   => '',
					'sizes' => '(min-width: 75em) 282px, (min-width: 40em) 50vw, 100vw',
				)
			);
			?>
		<?php else : ?>
			<div class="card__image card__image--empty"></div>
		<?php endif; ?>

		<?php if ( $esaa_result ) : ?>
			<span class="card__badge"><?php echo esc_html( get_post_type_object( 'event' )->labels->singular_name ); ?></span>
		<?php endif; ?>
	</div>

	<div class="card__body">
		<?php printf( '<h%d class="card__title">', $esaa_level ); ?>
			<a class="card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		<?php printf( '</h%d>', $esaa_level ); ?>

		<p class="card__meta">
			<time datetime="<?php echo esc_attr( esaa_event_date( 'Y-m-d' ) ); ?>"><?php echo esc_html( esaa_event_date( 'M j' ) ); ?></time><?php echo $esaa_extra ? esc_html( ', ' . implode( ', ', $esaa_extra ) ) : ''; ?>
		</p>

		<?php if ( $esaa_result ) : ?>
			<?php esaa_the_card_summary(); ?>
		<?php endif; ?>
	</div>
</article>
