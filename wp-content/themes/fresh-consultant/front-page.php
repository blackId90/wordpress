<?php
/**
 * Home page template.
 *
 * @package Fresh_Consultant
 */

get_header();

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/filter-bar' );

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only section pagination.
$fc_sert_paged = isset( $_GET['sert_paged'] ) ? max( 1, absint( wp_unslash( $_GET['sert_paged'] ) ) ) : 1;
$fc_non_paged  = isset( $_GET['non_paged'] ) ? max( 1, absint( wp_unslash( $_GET['non_paged'] ) ) ) : 1;
// phpcs:enable WordPress.Security.NonceVerification.Recommended

get_template_part(
	'template-parts/home/grid-section',
	null,
	array(
		'judul'      => __( 'Sertifikasi', 'fresh-consultant' ),
		'jenis'      => fc_jenis_slug( true ),
		'paged'      => $fc_sert_paged,
		'param'      => 'sert_paged',
		'background' => 'fc-section--light',
	)
);

get_template_part(
	'template-parts/home/grid-section',
	null,
	array(
		'judul'      => __( 'Non Sertifikasi', 'fresh-consultant' ),
		'jenis'      => fc_jenis_slug( false ),
		'paged'      => $fc_non_paged,
		'param'      => 'non_paged',
		'background' => 'fc-section--surface',
	)
);

get_footer();
