<?php
/**
 * Article card (zine, interview or past event write-up): image with a type label, title (the only link; it covers
 * the whole card) and a byline. Interviews get a play button on the image. Styles: .card in assets/css/components.css.
 * Load inside the loop with get_template_part( 'template-parts/card', 'article', array( 'heading_level' => 2 ) ).
 * Add 'result' => true in search results for a short summary and "Learn more"; there it also shows pages, labelled
 * "Page", with no byline.
 *
 * @package esaa
 */

$esaa_level  = (int) ( $args['heading_level'] ?? 3 );
$esaa_result = ! empty( $args['result'] );
$esaa_type   = get_post_type();
$esaa_byline = esaa_field( 'byline' );

// Write-ups show the date and the writer; zines and interviews show the writer, or the date when there is none.
if ( 'page' === $esaa_type ) {
	$esaa_meta = '';
} elseif ( 'past_event' === $esaa_type ) {
	$esaa_meta = implode( ' - ', array_filter( array( get_the_date(), $esaa_byline ) ) );
} elseif ( $esaa_byline ) {
	/* translators: %s: name of the writer. */
	$esaa_meta = sprintf( __( 'By %s', 'esaa' ), $esaa_byline );
} else {
	$esaa_meta = get_the_date();
}
?>
<article class="card card--article card--<?php echo esc_attr( $esaa_type ); ?><?php echo $esaa_result ? ' card--result' : ''; ?>">
	<div class="card__media">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php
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

		<span class="card__badge"><?php echo esc_html( get_post_type_object( $esaa_type )->labels->singular_name ); ?></span>

		<?php if ( 'interview' === $esaa_type ) : ?>
			<span class="card__play"><?php esaa_icon( 'play' ); ?></span>
		<?php endif; ?>
	</div>

	<div class="card__body">
		<?php printf( '<h%d class="card__title">', $esaa_level ); ?>
			<a class="card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		<?php printf( '</h%d>', $esaa_level ); ?>

		<?php if ( $esaa_meta ) : ?>
			<p class="card__meta"><?php echo esc_html( $esaa_meta ); ?></p>
		<?php endif; ?>

		<?php if ( $esaa_result ) : ?>
			<?php esaa_the_card_summary(); ?>
		<?php endif; ?>
	</div>
</article>
