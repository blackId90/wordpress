<?php
/**
 * Taxonomies and their default terms.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'FC_TAX_JENIS' ) ) {
	define( 'FC_TAX_JENIS', 'jenis_pelatihan' );
}

if ( ! defined( 'FC_TAX_KATEGORI' ) ) {
	define( 'FC_TAX_KATEGORI', 'kategori_pelatihan' );
}

if ( ! defined( 'FC_TAX_METODE' ) ) {
	define( 'FC_TAX_METODE', 'metode' );
}

if ( ! defined( 'FC_TAX_LOKASI' ) ) {
	define( 'FC_TAX_LOKASI', 'lokasi' );
}

/**
 * Register all pelatihan taxonomies.
 *
 * @return void
 */
function fc_register_taxonomies(): void {
	register_taxonomy(
		FC_TAX_JENIS,
		FC_CPT_PELATIHAN,
		array(
			'labels'            => array(
				'name'          => __( 'Jenis Pelatihan', 'fresh-consultant' ),
				'singular_name' => __( 'Jenis Pelatihan', 'fresh-consultant' ),
				'menu_name'     => __( 'Jenis Pelatihan', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Jenis', 'fresh-consultant' ),
				'edit_item'     => __( 'Edit Jenis', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Jenis', 'fresh-consultant' ),
			),
			'hierarchical'      => false,
			'public'            => true,
			'query_var'         => false,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'jenis-pelatihan' ),
		)
	);

	register_taxonomy(
		FC_TAX_KATEGORI,
		FC_CPT_PELATIHAN,
		array(
			'labels'            => array(
				'name'          => __( 'Kategori', 'fresh-consultant' ),
				'singular_name' => __( 'Kategori', 'fresh-consultant' ),
				'menu_name'     => __( 'Kategori', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Kategori', 'fresh-consultant' ),
				'edit_item'     => __( 'Edit Kategori', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Kategori', 'fresh-consultant' ),
			),
			'hierarchical'      => false,
			'public'            => true,
			'query_var'         => false,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'kategori-pelatihan' ),
		)
	);

	register_taxonomy(
		FC_TAX_METODE,
		FC_CPT_PELATIHAN,
		array(
			'labels'            => array(
				'name'          => __( 'Metode', 'fresh-consultant' ),
				'singular_name' => __( 'Metode', 'fresh-consultant' ),
				'menu_name'     => __( 'Metode', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Metode', 'fresh-consultant' ),
				'edit_item'     => __( 'Edit Metode', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Metode', 'fresh-consultant' ),
			),
			'hierarchical'      => false,
			'public'            => true,
			'query_var'         => false,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'metode' ),
		)
	);

	register_taxonomy(
		FC_TAX_LOKASI,
		FC_CPT_PELATIHAN,
		array(
			'labels'            => array(
				'name'          => __( 'Lokasi', 'fresh-consultant' ),
				'singular_name' => __( 'Lokasi', 'fresh-consultant' ),
				'menu_name'     => __( 'Lokasi', 'fresh-consultant' ),
				'all_items'     => __( 'Semua Lokasi', 'fresh-consultant' ),
				'edit_item'     => __( 'Edit Lokasi', 'fresh-consultant' ),
				'add_new_item'  => __( 'Tambah Lokasi', 'fresh-consultant' ),
			),
			'hierarchical'      => false,
			'public'            => true,
			'query_var'         => false,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array( 'slug' => 'lokasi' ),
		)
	);
}

/**
 * Map each taxonomy to the terms that must exist on activation.
 *
 * @return array<string, string[]>
 */
function fc_default_terms(): array {
	return array(
		FC_TAX_JENIS    => array( 'Sertifikasi', 'Non Sertifikasi' ),
		FC_TAX_KATEGORI => array( 'K3 & Safety' ),
		FC_TAX_METODE   => array( 'Online', 'Tatap Muka' ),
		FC_TAX_LOKASI   => array( 'Yogyakarta' ),
	);
}

/**
 * Create the default terms once when the theme is activated.
 *
 * @return void
 */
function fc_maybe_create_default_terms(): void {
	if ( ! taxonomy_exists( FC_TAX_JENIS ) ) {
		fc_register_taxonomies();
	}

	foreach ( fc_default_terms() as $taxonomy => $terms ) {
		foreach ( $terms as $term ) {
			if ( ! term_exists( $term, $taxonomy ) ) {
				wp_insert_term( $term, $taxonomy );
			}
		}
	}
}
