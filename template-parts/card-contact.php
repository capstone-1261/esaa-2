<?php
/**
 * Team contact card for the Contact Us page: round photo, name and email link of one exec (Execs in the admin).
 * Only execs with Show on Contact Us turned on get one; page-contact-us.php does the filtering.
 * The photo is decorative (the name sits right next to it), so it has empty alt text.
 * Load inside a loop of execs with get_template_part( 'template-parts/card', 'contact' ).
 *
 * @package esaa
 */

$esaa_email = sanitize_email( (string) esaa_field( 'email' ) );
?>
<div class="contact-card">
	<?php if ( has_post_thumbnail() ) : ?>
		<?php
		the_post_thumbnail(
			'thumbnail',
			array(
				'class' => 'contact-card__photo',
				'alt'   => '',
				'sizes' => '100px',
			)
		);
		?>
	<?php else : ?>
		<span class="contact-card__photo contact-card__photo--empty"></span>
	<?php endif; ?>

	<div class="contact-card__text">
		<p class="contact-card__name"><?php the_title(); ?></p>
		<?php if ( $esaa_email ) : ?>
			<?php
			// antispambot() turns the address into HTML entities, which browsers show normally but simple scrapers miss.
			// In the visible text, <wbr> lets a long address break after the @ instead of in the middle of a word.
			list( $esaa_user, $esaa_domain ) = explode( '@', $esaa_email, 2 );
			?>
			<a class="contact-card__email" href="mailto:<?php echo antispambot( $esaa_email ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- sanitized email, encoded by antispambot(). ?>"><?php echo antispambot( $esaa_user ) . '@<wbr>' . antispambot( $esaa_domain ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- as above. ?></a>
		<?php endif; ?>
	</div>
</div>
