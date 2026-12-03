<?php
/**
 * Numbered pagination: Previous, page numbers, Next, then "Page 1 of 4 - 48 items". Prints nothing when everything
 * fits on one page. On the first or last page the missing Previous or Next stays in the row as a greyed-out box
 * (hidden from screen readers), so the numbers don't jump around. Phones show "Prev" to fit the row.
 * Pass array( 'query' => $custom_query ) for a custom WP_Query; defaults to the main query.
 * Styles: .pagination in assets/css/components.css.
 *
 * @package esaa
 */

$esaa_query = $args['query'] ?? $GLOBALS['wp_query'];
$esaa_total = (int) $esaa_query->max_num_pages;
$esaa_page  = max( 1, (int) get_query_var( 'paged' ) );

if ( $esaa_total < 2 ) {
	return;
}

// Both labels are in the HTML; CSS shows "Prev" on phones and "Previous" from 30em.
$esaa_prev = '<span class="pagination__short">' . esc_html__( 'Prev', 'esaa' ) . '</span><span class="pagination__long">' . esc_html__( 'Previous', 'esaa' ) . '</span>';
$esaa_next = esc_html__( 'Next', 'esaa' );

$esaa_links = paginate_links(
	array(
		'total'              => $esaa_total,
		'current'            => $esaa_page,
		'type'               => 'array',
		'mid_size'           => 1,
		'prev_text'          => $esaa_prev,
		'next_text'          => $esaa_next,
		'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Page', 'esaa' ) . ' </span>',
	)
);
?>
<nav class="pagination" aria-label="<?php esc_attr_e( 'Pagination', 'esaa' ); ?>">
	<ul class="pagination__list">
		<?php if ( 1 === $esaa_page ) : ?>
			<li aria-hidden="true"><span class="page-numbers prev is-disabled"><?php echo wp_kses_post( $esaa_prev ); ?></span></li>
		<?php endif; ?>

		<?php foreach ( (array) $esaa_links as $esaa_link ) : ?>
			<li><?php echo wp_kses_post( $esaa_link ); ?></li>
		<?php endforeach; ?>

		<?php if ( $esaa_total === $esaa_page ) : ?>
			<li aria-hidden="true"><span class="page-numbers next is-disabled"><?php echo esc_html( $esaa_next ); ?></span></li>
		<?php endif; ?>
	</ul>

	<p class="pagination__status">
		<?php
		printf(
			/* translators: 1: current page, 2: total pages, 3: total items. */
			esc_html__( 'Page %1$d of %2$d - %3$d items', 'esaa' ),
			(int) $esaa_page,
			(int) $esaa_total,
			(int) $esaa_query->found_posts
		);
		?>
	</p>
</nav>
