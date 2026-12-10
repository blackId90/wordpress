<?php
/**
 * Template helper functions and defensive parsers.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a single meta value with a string fallback.
 *
 * @param int    $post_id  Post ID.
 * @param string $key      Meta key, e.g. `_fc_tanggal`.
 * @param string $fallback Value when the meta is missing or not a string.
 * @return string
 */
function fc_get_meta( int $post_id, string $key, string $fallback = '' ): string {
	$value = get_post_meta( $post_id, $key, true );

	if ( is_string( $value ) && '' !== $value ) {
		return $value;
	}

	return $fallback;
}

/**
 * Split a raw textarea into trimmed, non-empty lines.
 *
 * @param string $raw Raw textarea value.
 * @return string[]
 */
function fc_parse_lines( string $raw ): array {
	$lines = preg_split( '/\R/', $raw );

	if ( ! is_array( $lines ) ) {
		return array();
	}

	$items = array();

	foreach ( $lines as $line ) {
		$line = trim( $line );

		if ( '' !== $line ) {
			$items[] = $line;
		}
	}

	return $items;
}

/**
 * Parse module text where blank lines separate groups.
 *
 * The first line of each group is the title, the remaining lines are items.
 *
 * @param string $raw Raw textarea value.
 * @return array<int, array{judul: string, items: string[]}>
 */
function fc_parse_modul( string $raw ): array {
	$raw = trim( $raw );

	if ( '' === $raw ) {
		return array();
	}

	$groups = preg_split( '/\R\s*\R/', $raw );

	if ( ! is_array( $groups ) ) {
		return array();
	}

	$modul = array();

	foreach ( $groups as $group ) {
		$lines = fc_parse_lines( $group );

		if ( empty( $lines ) ) {
			continue;
		}

		$judul = array_shift( $lines );

		$modul[] = array(
			'judul' => $judul,
			'items' => $lines,
		);
	}

	return $modul;
}

/**
 * Parse schedule lines with the format `tanggal | tempat | kota`.
 *
 * Rows with fewer than two columns are skipped without warnings; a missing
 * city is stored as an empty string.
 *
 * @param string $raw Raw textarea value.
 * @return array<int, array{tanggal: string, tempat: string, kota: string}>
 */
function fc_parse_jadwal( string $raw ): array {
	$jadwal = array();

	foreach ( fc_parse_lines( $raw ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line ) );

		if ( count( $parts ) < 2 ) {
			continue;
		}

		$jadwal[] = array(
			'tanggal' => $parts[0],
			'tempat'  => $parts[1],
			'kota'    => $parts[2] ?? '',
		);
	}

	return $jadwal;
}

/**
 * Return the first term name for a post in a taxonomy.
 *
 * @param int    $post_id  Post ID.
 * @param string $taxonomy Taxonomy name.
 * @return string
 */
function fc_first_term_name( int $post_id, string $taxonomy ): string {
	$terms = get_the_terms( $post_id, $taxonomy );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return '';
	}

	return $terms[0]->name;
}

/**
 * Collect the card meta for a pelatihan.
 *
 * @param int $post_id Post ID.
 * @return array{tanggal: string, kategori: string, lokasi: string, metode: string}
 */
function fc_card_meta( int $post_id ): array {
	return array(
		'tanggal'  => fc_get_meta( $post_id, '_fc_tanggal' ),
		'kategori' => fc_first_term_name( $post_id, FC_TAX_KATEGORI ),
		'lokasi'   => fc_first_term_name( $post_id, FC_TAX_LOKASI ),
		'metode'   => fc_first_term_name( $post_id, FC_TAX_METODE ),
	);
}

/**
 * Render one pelatihan card.
 *
 * @param int  $post_id Post ID.
 * @param bool $output   Whether to print the markup.
 * @return string
 */
function fc_render_pelatihan_card( int $post_id, bool $output = true ): string {
	$meta      = fc_card_meta( $post_id );
	$permalink = get_permalink( $post_id );
	$title     = get_the_title( $post_id );
	$thumb     = get_the_post_thumbnail(
		$post_id,
		'medium',
		array(
			'class'   => 'fc-card__img',
			'loading' => 'lazy',
		)
	);

	if ( '' === $thumb ) {
		$thumb = '<img class="fc-card__img" src="' . esc_url( fc_asset( 'images/thumb-1.jpg' ) ) . '" alt="' . esc_attr( $title ) . '" loading="lazy">';
	}

	$html = '<article class="fc-card">';

	if ( '' !== $meta['metode'] ) {
		$html .= '<span class="fc-badge">' . esc_html( $meta['metode'] ) . '</span>';
	}

	$html .= '<a class="fc-card__media" href="' . esc_url( $permalink ) . '" tabindex="-1" aria-hidden="true">' . $thumb . '</a>';
	$html .= '<div class="fc-card__body">';
	$html .= '<h3 class="fc-card__title"><a href="' . esc_url( $permalink ) . '">' . esc_html( $title ) . '</a></h3>';

	$meta_parts = array_filter( array( $meta['kategori'], $meta['lokasi'] ) );
	if ( ! empty( $meta_parts ) ) {
		$html .= '<p class="fc-card__meta">' . esc_html( implode( ' | ', $meta_parts ) ) . '</p>';
	}

	if ( '' !== $meta['tanggal'] ) {
		$html .= '<p class="fc-card__date">';
		$html .= '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.8"></rect><path d="M3 9h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path></svg>';
		$html .= ' ' . esc_html( $meta['tanggal'] );
		$html .= '</p>';
	}

	$html .= '</div></article>';

	if ( $output ) {
		echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Every part is escaped above.
	}

	return $html;
}

/**
 * Render the cards for a section query.
 *
 * @param WP_Query $query Section query.
 * @return string
 */
function fc_render_cards( WP_Query $query ): string {
	if ( ! $query->have_posts() ) {
		return '<p class="fc-empty">' . esc_html__( 'Tidak ada pelatihan', 'fresh-consultant' ) . '</p>';
	}

	$html = '';

	foreach ( $query->posts as $fc_post ) {
		$html .= fc_render_pelatihan_card( (int) $fc_post->ID, false );
	}

	return $html;
}

/**
 * Render a filter select control.
 *
 * @param string $name        Field name.
 * @param string $label       Accessible label.
 * @param array  $options     Map of value => label.
 * @param string $current     Current value.
 * @param string $placeholder Placeholder label for the empty option.
 * @return void
 */
function fc_render_select( string $name, string $label, array $options, string $current, string $placeholder = '' ): void {
	echo '<label class="fc-select">';
	echo '<span class="screen-reader-text">' . esc_html( $label ) . '</span>';
	echo '<select name="' . esc_attr( $name ) . '" aria-label="' . esc_attr( $label ) . '">';

	if ( '' !== $placeholder ) {
		printf( '<option value="">%s</option>', esc_html( $placeholder ) );
	}

	foreach ( $options as $value => $text ) {
		printf(
			'<option value="%1$s"%2$s>%3$s</option>',
			esc_attr( $value ),
			selected( $current, $value, false ),
			esc_html( $text )
		);
	}

	echo '</select>';
	echo '</label>';
}

/**
 * Build pagination links for one home section.
 *
 * @param int    $total_pages Total pages.
 * @param int    $current     Current page.
 * @param string $param       Query param for this section.
 * @param array  $extra_args  Extra query args to keep.
 * @return string
 */
function fc_pagination( int $total_pages, int $current, string $param, array $extra_args = array() ): string {
	if ( $total_pages < 2 ) {
		return '';
	}

	$params = fc_get_filter_params();
	$keep   = array();

	foreach ( array( 's', 'kategori', 'metode', 'jenis', 'lokasi' ) as $key ) {
		if ( '' !== $params[ $key ] ) {
			$keep[ $key ] = $params[ $key ];
		}
	}

	if ( 'terbaru' !== $params['urutkan'] ) {
		$keep['urutkan'] = $params['urutkan'];
	}

	$other = 'sert_paged' === $param ? 'non_paged' : 'sert_paged';

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only pagination state.
	if ( isset( $_GET[ $other ] ) ) {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only pagination state.
		$keep[ $other ] = max( 1, absint( wp_unslash( $_GET[ $other ] ) ) );
	}

	$keep = array_merge( $keep, $extra_args );

	$base = add_query_arg( $keep, home_url( '/' ) );
	$base = add_query_arg( $param, '%#%', $base );

	$links = paginate_links(
		array(
			'base'      => $base,
			'format'    => '',
			'current'   => max( 1, $current ),
			'total'     => $total_pages,
			'type'      => 'array',
			'prev_text' => '<span aria-hidden="true">&lsaquo;</span><span class="screen-reader-text">' . esc_html__( 'Sebelumnya', 'fresh-consultant' ) . '</span>',
			'next_text' => '<span aria-hidden="true">&rsaquo;</span><span class="screen-reader-text">' . esc_html__( 'Berikutnya', 'fresh-consultant' ) . '</span>',
		)
	);

	if ( empty( $links ) ) {
		return '';
	}

	$items = '';

	foreach ( $links as $link ) {
		$items .= '<li>' . $link . '</li>';
	}

	return '<nav class="fc-pagination__nav" aria-label="' . esc_attr__( 'Navigasi halaman', 'fresh-consultant' ) . '"><ul class="fc-pagination__list">' . $items . '</ul></nav>';
}
