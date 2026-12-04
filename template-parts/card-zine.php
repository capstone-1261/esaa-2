<?php

/**
 * This is a template for all the cards in the main articles page, taken and adjusted from the card-article.php
 * Why not just use the card-article.php? It's styled for the homepage, which is a little different than the ones in articles
 * 
 * Zine card: poster, title (the only link; it covers the whole card),
 * then one line with the meta data, data change depends on whether it is zines, interviews, or past events
 * 
 * Styles: .card in assets/css/articles.css.
 * Load inside the loop with get_template_part( 'template-parts/card', 'zine', array( 'heading_level' => 3 ) ).
 *
 * @package esaa
 */

$esaa_level = (int) ($args['heading_level'] ?? 3);
$esaa_type   = get_post_type();
$esaa_byline = esaa_field('byline');

// Write-ups show the date and the writer; zines and interviews show the writer, or the date when there is none.
if ('past_event' === $esaa_type) {
	$esaa_meta = implode(' - ', array_filter(array(get_the_date(), $esaa_byline)));
} elseif ($esaa_byline) {
	/* translators: %s: name of the writer. */
	$esaa_meta = sprintf(__('By %s', 'esaa'), $esaa_byline);
} else {
	$esaa_meta = "";
}
?>

<article class="articles__card">
	<?php if (has_post_thumbnail()) : ?>
		<?php
		// The poster repeats the title and author, so screen readers skip it (empty alt).
		the_post_thumbnail(
			'medium_large',
			array(
				'class' => 'image',
				'alt'   => '',
				'sizes' => '(min-width: 75em) 282px, (min-width: 40em) 50vw, 100vw',
			)
		);
		?>
	<?php else : ?>
		<div class="image image__empty"></div>
	<?php endif; ?>


	<?php printf('<h%d class="card__title">', $esaa_level); ?>
	<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
	<?php printf('</h%d>', $esaa_level); ?>
	<?php if ($esaa_meta) : ?>
		<p class="card__meta"><?php echo esc_html($esaa_meta); ?></p>
	<?php endif; ?>
</article>