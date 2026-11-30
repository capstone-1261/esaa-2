<?php
/**
 * "Want to join us?" band: a Contact ESAA button and a link to About Us. Sits above the footer on the home page,
 * and any other page can add it with get_template_part( 'template-parts/cta' ). Styles: .cta in components.css.
 *
 * @package esaa
 */

?>
<section class="cta" aria-labelledby="cta-title">
	<div class="container cta__inner">
		<h2 id="cta-title" class="cta__title"><?php esc_html_e( 'Want to join us?', 'esaa' ); ?></h2>
		<div class="cta__actions">
			<a class="button button--gold" href="<?php echo esc_url( esaa_page_url( 'contact-us' ) ); ?>"><?php esc_html_e( 'Contact ESAA', 'esaa' ); ?></a>
			<p class="cta__more">
				<?php esc_html_e( 'or', 'esaa' ); ?>
				<a href="<?php echo esc_url( esaa_page_url( 'about-us' ) ); ?>"><?php esc_html_e( 'learn more about who we are', 'esaa' ); ?></a>
			</p>
		</div>
	</div>
</section>
