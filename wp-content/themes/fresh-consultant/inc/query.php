<?php
/**
 * Pelatihan filter parsing and query building.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Collect and sanitise the current filter parameters from the request.
 *
 * @return array{s: string, kategori: string, metode: string, jenis: string, lokasi: string, urutkan: string}
 */
function fc_get_filter_params(): array {
	// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only filters; no state changes.
	$params = array(
		's'        => isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '',
		'kategori' => isset( $_GET['kategori'] ) ? sanitize_title( wp_unslash( $_GET['kategori'] ) ) : '',
		'metode'   => isset( $_GET['metode'] ) ? sanitize_title( wp_unslash( $_GET['metode'] ) ) : '',
		'jenis'    => isset( $_GET['jenis'] ) ? sanitize_title( wp_unslash( $_GET['jenis'] ) ) : '',
		'lokasi'   => isset( $_GET['lokasi'] ) ? sanitize_title( wp_unslash( $_GET['lokasi'] ) ) : '',
		'urutkan'  => isset( $_GET['urutkan'] ) ? sanitize_text_field( wp_unslash( $_GET['urutkan'] ) ) : 'terbaru',
	);
	// phpcs:enable WordPress.Security.NonceVerification.Recommended

	if ( ! in_array( $params['urutkan'], array( 'terbaru', 'terlama', 'judul' ), true ) ) {
		$params['urutkan'] = 'terbaru';
	}

	return $params;
}

/**
 * Resolve the slug of the Sertifikasi or Non Sertifikasi term.
 *
 * @param bool $sertifikasi Whether to resolve the Sertifikasi term.
 * @return string
 */
function fc_jenis_slug( bool $sertifikasi ): string {
	$name = $sertifikasi ? 'Sertifikasi' : 'Non Sertifikasi';
	$term = get_term_by( 'name', $name, FC_TAX_JENIS );

	if ( $term instanceof WP_Term ) {
		return $term->slug;
	}

	return $sertifikasi ? 'sertifikasi' : 'non-sertifikasi';
}

/**
 * Build a pelatihan query for one section and the active filters.
 *
 * @param string $jenis_slug Taxonomy slug for `jenis_pelatihan`.
 * @param int    $paged      Requested page.
 * @param array  $params     Output of fc_get_filter_params().
 * @return WP_Query
 */
function fc_build_pelatihan_query( string $jenis_slug, int $paged, array $params ): WP_Query {
	$args = array(
		'post_type'           => FC_CPT_PELATIHAN,
		'post_status'         => 'publish',
		'posts_per_page'      => 12,
		'paged'               => max( 1, $paged ),
		'ignore_sticky_posts' => true,
	);

	$tax_query = array( 'relation' => 'AND' );

	if ( '' !== $jenis_slug ) {
		$tax_query[] = array(
			'taxonomy' => FC_TAX_JENIS,
			'field'    => 'slug',
			'terms'    => $jenis_slug,
		);
	}

	if ( '' === $jenis_slug && ! empty( $params['jenis'] ) ) {
		$tax_query[] = array(
			'taxonomy' => FC_TAX_JENIS,
			'field'    => 'slug',
			'terms'    => $params['jenis'],
		);
	}

	$filters = array(
		'kategori' => FC_TAX_KATEGORI,
		'metode'   => FC_TAX_METODE,
		'lokasi'   => FC_TAX_LOKASI,
	);

	foreach ( $filters as $param => $taxonomy ) {
		if ( ! empty( $params[ $param ] ) ) {
			$tax_query[] = array(
				'taxonomy' => $taxonomy,
				'field'    => 'slug',
				'terms'    => $params[ $param ],
			);
		}
	}

	if ( count( $tax_query ) > 1 ) {
		// phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Required to filter pelatihan by taxonomy.
		$args['tax_query'] = $tax_query;
	}

	if ( ! empty( $params['s'] ) ) {
		$args['s'] = $params['s'];
	}

	switch ( $params['urutkan'] ) {
		case 'terlama':
			$args['orderby'] = 'date';
			$args['order']   = 'ASC';
			break;
		case 'judul':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		default:
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
			break;
	}

	return new WP_Query( $args );
}
