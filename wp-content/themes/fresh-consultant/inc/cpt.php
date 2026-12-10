<?php
/**
 * Custom post types.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'FC_CPT_PELATIHAN' ) ) {
	define( 'FC_CPT_PELATIHAN', 'pelatihan' );
}

if ( ! defined( 'FC_CPT_PENDAFTARAN' ) ) {
	define( 'FC_CPT_PENDAFTARAN', 'pendaftaran' );
}

/**
 * Register the pelatihan and pendaftaran post types.
 *
 * @return void
 */
function fc_register_post_types(): void {
	register_post_type(
		FC_CPT_PELATIHAN,
		array(
			'labels'       => array(
				'name'               => __( 'Pelatihan', 'fresh-consultant' ),
				'singular_name'      => __( 'Pelatihan', 'fresh-consultant' ),
				'menu_name'          => __( 'Pelatihan', 'fresh-consultant' ),
				'add_new'            => __( 'Tambah Baru', 'fresh-consultant' ),
				'add_new_item'       => __( 'Tambah Pelatihan', 'fresh-consultant' ),
				'edit_item'          => __( 'Edit Pelatihan', 'fresh-consultant' ),
				'new_item'           => __( 'Pelatihan Baru', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Pelatihan', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Pelatihan', 'fresh-consultant' ),
				'not_found'          => __( 'Tidak ada pelatihan.', 'fresh-consultant' ),
				'not_found_in_trash' => __( 'Tidak ada pelatihan di sampah.', 'fresh-consultant' ),
			),
			'public'       => true,
			'has_archive'  => false,
			'rewrite'      => array( 'slug' => 'pelatihan' ),
			'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
			'show_in_rest' => true,
			'menu_icon'    => 'dashicons-welcome-learn-more',
		)
	);

	register_post_type(
		FC_CPT_PENDAFTARAN,
		array(
			'labels'              => array(
				'name'               => __( 'Pendaftaran', 'fresh-consultant' ),
				'singular_name'      => __( 'Pendaftaran', 'fresh-consultant' ),
				'menu_name'          => __( 'Pendaftaran', 'fresh-consultant' ),
				'all_items'          => __( 'Semua Pendaftaran', 'fresh-consultant' ),
				'edit_item'          => __( 'Edit Pendaftaran', 'fresh-consultant' ),
				'view_item'          => __( 'Lihat Pendaftaran', 'fresh-consultant' ),
				'search_items'       => __( 'Cari Pendaftaran', 'fresh-consultant' ),
				'not_found'          => __( 'Tidak ada pendaftaran.', 'fresh-consultant' ),
				'not_found_in_trash' => __( 'Tidak ada pendaftaran di sampah.', 'fresh-consultant' ),
			),
			'public'              => false,
			'publicly_queryable'  => false,
			'exclude_from_search' => true,
			'show_ui'             => true,
			'has_archive'         => false,
			'rewrite'             => false,
			'supports'            => array( 'title', 'custom-fields' ),
			'capability_type'     => 'post',
			'map_meta_cap'        => true,
			'menu_icon'           => 'dashicons-clipboard',
		)
	);
}

add_action( 'manage_pendaftaran_posts_columns', 'fc_pendaftaran_columns' );
add_action( 'manage_pendaftaran_posts_custom_column', 'fc_pendaftaran_column_content', 10, 2 );
add_action( 'add_meta_boxes', 'fc_pendaftaran_meta_box' );

/**
 * Add the registration summary columns.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function fc_pendaftaran_columns( array $columns ): array {
	$extra = array(
		'fc_perusahaan' => __( 'Perusahaan', 'fresh-consultant' ),
		'fc_email'      => __( 'Email', 'fresh-consultant' ),
		'fc_hp'         => __( 'HP', 'fresh-consultant' ),
		'fc_pelatihan'  => __( 'Pelatihan', 'fresh-consultant' ),
		'fc_sumber'     => __( 'Sumber', 'fresh-consultant' ),
		'fc_tanggal'    => __( 'Tanggal', 'fresh-consultant' ),
	);

	$result = array();

	foreach ( $columns as $key => $label ) {
		$result[ $key ] = $label;

		if ( 'title' === $key ) {
			$result = array_merge( $result, $extra );
		}
	}

	return $result;
}

/**
 * Render one registration summary column.
 *
 * @param string $column  Column key.
 * @param int    $post_id Registration post ID.
 * @return void
 */
function fc_pendaftaran_column_content( string $column, int $post_id ): void {
	$map = array(
		'fc_perusahaan' => '_fc_perusahaan',
		'fc_email'      => '_fc_email',
		'fc_hp'         => '_fc_hp',
		'fc_pelatihan'  => '_fc_judul_pelatihan',
		'fc_sumber'     => '_fc_sumber',
	);

	if ( 'fc_tanggal' === $column ) {
		echo esc_html( get_the_date( 'd M Y H:i', $post_id ) );
		return;
	}

	if ( isset( $map[ $column ] ) ) {
		echo esc_html( (string) get_post_meta( $post_id, $map[ $column ], true ) );
	}
}

/**
 * Register the read-only registration meta box.
 *
 * @return void
 */
function fc_pendaftaran_meta_box(): void {
	add_meta_box(
		'fc-pendaftaran-data',
		__( 'Data Pendaftaran', 'fresh-consultant' ),
		'fc_render_pendaftaran_meta_box',
		FC_CPT_PENDAFTARAN,
		'normal',
		'high'
	);
}

/**
 * Render the read-only registration data.
 *
 * @param WP_Post $post Registration post.
 * @return void
 */
function fc_render_pendaftaran_meta_box( WP_Post $post ): void {
	echo '<table class="widefat striped"><tbody>';

	foreach ( fc_pendaftaran_meta_fields() as $key => $label ) {
		$value = (string) get_post_meta( $post->ID, $key, true );

		if ( '_fc_email_sent' === $key ) {
			$value = '1' === $value ? __( 'Ya', 'fresh-consultant' ) : __( 'Tidak', 'fresh-consultant' );
		}

		if ( '_fc_sumber' === $key ) {
			$value = 'detail' === $value ? __( 'Detail pelatihan', 'fresh-consultant' ) : __( 'Halaman pendaftaran', 'fresh-consultant' );
		}

		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( $value ) ) . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- esc_html applied; nl2br only adds line breaks.
	}

	echo '</tbody></table>';
}
