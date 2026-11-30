<?php
/**
 * Exec card for the About Us page: a photo-and-name card with a bio note beside it.
 * The email is left out here; it belongs under Team Contacts on the Contact Us page.
 * Load inside the loop with get_template_part( 'template-parts/card', 'exec' ).
 *
 * @package esaa
 */

$esaa_details = array_filter( array( esaa_field( 'grade' ), esaa_field( 'school' ) ) );
$esaa_quote   = esaa_field( 'quote' );
?>
<article class="exec-card">
	<div class="exec-card__profile">
		<?php if ( has_post_thumbnail() ) : ?>
			<?php
			the_post_thumbnail(
				'large',
				array(
					'class' => 'exec-card__photo',
					'alt'   => '',
					'sizes' => '(min-width: 60em) 300px, 80vw',
				)
			);
			?>
		<?php endif; ?>

		<h3 class="exec-card__name"><?php the_title(); ?></h3>

		<?php if ( $esaa_details ) : ?>
			<p class="exec-card__details"><?php echo esc_html( implode( ', ', $esaa_details ) ); ?></p>
		<?php endif; ?>
	</div>

	<div class="exec-card__note">
		<div class="exec-card__bio">
			<?php the_content(); ?>
		</div>

		<?php if ( $esaa_quote ) : ?>
			<p class="exec-card__quote">&ldquo;<?php echo esc_html( $esaa_quote ); ?>&rdquo;</p>
		<?php endif; ?>
	</div>
</article>