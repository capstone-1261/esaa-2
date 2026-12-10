<?php
/**
 * Contact Us page: title and intro, then the "Send us a message!" form (columns 1 to 6 on desktop) and the team
 * contacts (columns 7 to 12), then the FAQ. The intro and the FAQ come from the page's content in the editor (FAQ
 * questions are Details blocks); team contacts are the Execs posts with Show on Contact Us turned on. The form is
 * handled in inc/contact-form.php.
 * Styles: assets/css/pages/page-contact-us.css.
 *
 * @package esaa
 */

$esaa_form   = esaa_contact_form_state();
$esaa_values = $esaa_form['values'];
$esaa_errors = $esaa_form['errors'];
$esaa_sent   = isset( $_GET['sent'] ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- only shows the thank-you message.

// The page's content in the editor holds the intro and the FAQ: each Details block (question as its summary, answer
// inside) becomes an FAQ item at the bottom of the page, and everything else is the intro under the title.
$esaa_intro = array();
$esaa_faq   = array();
foreach ( parse_blocks( (string) get_post_field( 'post_content', get_queried_object_id() ) ) as $esaa_block ) {
	if ( 'core/details' === $esaa_block['blockName'] ) {
		$esaa_faq[] = $esaa_block;
	} elseif ( $esaa_block['blockName'] || trim( $esaa_block['innerHTML'] ) ) {
		$esaa_intro[] = $esaa_block;
	}
}

// Team contacts: only execs with Show on Contact Us turned on, in the order set in the Execs admin (Page Attributes >
// Order). Everyone else still appears on the About Us page. New execs start switched off, so nobody is listed by accident.
$esaa_execs = new WP_Query(
	array(
		'post_type'      => 'exec',
		'posts_per_page' => -1,
		'meta_query'     => array(
			array(
				'key'   => 'show_on_contact',
				'value' => '1',
			),
		),
		'orderby'        => array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		),
		'no_found_rows'  => true,
	)
);

// Field name => label, input type, autocomplete, maximum length.
$esaa_fields = array(
	'name'    => array( __( 'Full name', 'esaa' ), 'text', 'name', 100 ),
	'email'   => array( __( 'Email', 'esaa' ), 'email', 'email', 254 ),
	'subject' => array( __( 'Subject', 'esaa' ), 'text', 'off', 150 ),
	'message' => array( __( 'Message', 'esaa' ), 'textarea', 'off', 5000 ),
);

get_header(); ?>

<main id="main" class="contact-page has-dots">
	<div class="container">
		<header class="contact-page__header">
			<h1 class="contact-page__title"><?php the_title(); ?></h1>
			<div class="contact-page__intro">
				<?php if ( $esaa_intro ) : ?>
					<?php echo apply_filters( 'the_content', serialize_blocks( $esaa_intro ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- page content, filtered like the_content(). ?>
				<?php else : ?>
					<p><?php esc_html_e( 'Questions, ideas, or want to join? Send us a message and an exec will get back to you.', 'esaa' ); ?></p>
				<?php endif; ?>
			</div>
		</header>

		<div class="contact-page__grid">
			<section class="contact-form" id="contact-form" aria-labelledby="contact-form-title">
				<h2 id="contact-form-title" class="contact-form__title"><?php esc_html_e( 'Send us a message!', 'esaa' ); ?></h2>

				<?php if ( $esaa_sent ) : ?>
					<div class="form-status" id="contact-status" tabindex="-1">
						<p><?php esc_html_e( 'Thank you! Your message is on its way, and an exec will get back to you soon.', 'esaa' ); ?></p>
					</div>
				<?php elseif ( $esaa_errors ) : ?>
					<div class="form-errors" id="contact-status" tabindex="-1">
						<h3 class="form-errors__title"><?php esc_html_e( 'Your message was not sent', 'esaa' ); ?></h3>
						<ul class="form-errors__list">
							<?php foreach ( $esaa_errors as $esaa_key => $esaa_error ) : ?>
								<li>
									<?php if ( isset( $esaa_fields[ $esaa_key ] ) ) : ?>
										<a href="#contact-<?php echo esc_attr( $esaa_key ); ?>"><?php echo esc_html( $esaa_error ); ?></a>
									<?php else : ?>
										<?php echo esc_html( $esaa_error ); ?>
									<?php endif; ?>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php
				// The form returns to #contact-status: the browser scrolls to the thank-you or error message and moves
				// keyboard and screen reader focus to it (it has tabindex="-1"), so no script is needed.
				?>
				<form class="contact-form__form" method="post" action="<?php echo esc_url( get_permalink() . '#contact-status' ); ?>" novalidate>
					<?php foreach ( $esaa_fields as $esaa_key => list( $esaa_label, $esaa_type, $esaa_auto, $esaa_max ) ) : ?>
						<?php
						$esaa_id    = 'contact-' . $esaa_key;
						$esaa_error = $esaa_errors[ $esaa_key ] ?? '';
						$esaa_value = $esaa_values[ $esaa_key ] ?? '';
						$esaa_attrs = sprintf(
							'class="field__input" id="%1$s" name="contact_%2$s" maxlength="%3$d" autocomplete="%4$s"%5$s%6$s',
							esc_attr( $esaa_id ),
							esc_attr( $esaa_key ),
							$esaa_max,
							esc_attr( $esaa_auto ),
							'subject' === $esaa_key ? '' : ' required',
							$esaa_error ? ' aria-invalid="true" aria-describedby="' . esc_attr( $esaa_id ) . '-error"' : ''
						);
						?>
						<div class="field">
							<label class="field__label" for="<?php echo esc_attr( $esaa_id ); ?>">
								<?php echo esc_html( $esaa_label ); ?>
								<?php if ( 'subject' === $esaa_key ) : ?>
									<span class="field__optional"><?php esc_html_e( '(optional)', 'esaa' ); ?></span>
								<?php endif; ?>
							</label>
							<?php if ( $esaa_error ) : ?>
								<p class="field__error" id="<?php echo esc_attr( $esaa_id ); ?>-error">
									<span class="screen-reader-text"><?php esc_html_e( 'Error:', 'esaa' ); ?></span> <?php echo esc_html( $esaa_error ); ?>
								</p>
							<?php endif; ?>
							<?php if ( 'textarea' === $esaa_type ) : ?>
								<textarea <?php echo $esaa_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?> rows="6"><?php echo esc_textarea( $esaa_value ); ?></textarea>
							<?php else : ?>
								<input type="<?php echo esc_attr( $esaa_type ); ?>" <?php echo $esaa_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?> value="<?php echo esc_attr( $esaa_value ); ?>">
							<?php endif; ?>
						</div>
					<?php endforeach; ?>

					<?php // Spam trap: hidden from people and screen readers; bots that fill it in are ignored. ?>
					<div class="contact-form__trap" aria-hidden="true">
						<label for="contact-website"><?php esc_html_e( 'Website', 'esaa' ); ?></label>
						<input type="text" id="contact-website" name="contact_website" tabindex="-1" autocomplete="off">
					</div>

					<input type="hidden" name="esaa_contact" value="1">
					<?php wp_nonce_field( 'esaa_contact', 'esaa_contact_nonce', false ); ?>
					<button class="button contact-form__submit" type="submit"><?php esc_html_e( 'Send message', 'esaa' ); ?></button>
				</form>
				<?php
				// Keeps the card straight once someone starts using it. Pressing the Message box's resize handle doesn't
				// focus the box, so :focus-within alone would let the card tilt back while it is being resized.
				wp_print_inline_script_tag(
					"( function () { var form = document.getElementById( 'contact-form' ); var use = function () { form.classList.add( 'is-in-use' ); }; form.addEventListener( 'pointerdown', use, { once: true } ); form.addEventListener( 'focusin', use, { once: true } ); }() );"
				);
				?>
			</section>

			<?php if ( $esaa_execs->have_posts() ) : ?>
				<section class="team-contacts" aria-labelledby="team-contacts-title">
					<h2 id="team-contacts-title" class="section-heading__title team-contacts__title"><?php esc_html_e( 'Team Contacts', 'esaa' ); ?></h2>
					<ul class="team-contacts__list">
						<?php while ( $esaa_execs->have_posts() ) : ?>
							<?php $esaa_execs->the_post(); ?>
							<li><?php get_template_part( 'template-parts/card', 'contact' ); ?></li>
						<?php endwhile; ?>
					</ul>
					<?php wp_reset_postdata(); ?>
				</section>
			<?php endif; ?>
		</div>

		<?php if ( $esaa_faq ) : ?>
			<section class="faq" aria-labelledby="faq-title">
				<h2 id="faq-title" class="section-heading__title faq__title"><?php esc_html_e( 'Frequently Asked Questions', 'esaa' ); ?></h2>
				<div class="faq__list">
					<?php echo apply_filters( 'the_content', serialize_blocks( $esaa_faq ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- page content, filtered like the_content(). ?>
				</div>
			</section>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
