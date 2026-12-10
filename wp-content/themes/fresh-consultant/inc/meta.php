<?php
/**
 * Pelatihan detail meta box.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'add_meta_boxes', 'fc_add_meta_box' );
add_action( 'save_post_pelatihan', 'fc_save_meta_box' );

/**
 * Describe the editable detail fields.
 *
 * @return array<string, array<string, mixed>>
 */
function fc_meta_fields(): array {
	return array(
		'_fc_tanggal'          => array(
			'label' => __( 'Tanggal', 'fresh-consultant' ),
			'type'  => 'text',
		),
		'_fc_termasuk'         => array(
			'label' => __( 'Termasuk', 'fresh-consultant' ),
			'type'  => 'text',
		),
		'_fc_modul'            => array(
			'label' => __( 'Modul', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 8,
			'help'  => __( 'Pisahkan grup dengan baris kosong. Baris pertama grup menjadi judul, baris berikutnya menjadi item.', 'fresh-consultant' ),
		),
		'_fc_persyaratan'      => array(
			'label' => __( 'Persyaratan', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu persyaratan per baris.', 'fresh-consultant' ),
		),
		'_fc_fasilitas'        => array(
			'label' => __( 'Fasilitas', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu fasilitas per baris.', 'fresh-consultant' ),
		),
		'_fc_metode_pelatihan' => array(
			'label' => __( 'Metode Pelatihan', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu metode per baris.', 'fresh-consultant' ),
		),
		'_fc_jadwal'           => array(
			'label' => __( 'Jadwal', 'fresh-consultant' ),
			'type'  => 'textarea',
			'rows'  => 6,
			'help'  => __( 'Satu jadwal per baris dengan format: tanggal | tempat | kota.', 'fresh-consultant' ),
		),
	);
}

/**
 * Register the detail meta box on pelatihan.
 *
 * @return void
 */
function fc_add_meta_box(): void {
	add_meta_box(
		'fc-detail',
		__( 'Detail Pelatihan', 'fresh-consultant' ),
		'fc_render_meta_box',
		FC_CPT_PELATIHAN,
		'normal',
		'high'
	);
}

/**
 * Render the detail meta box.
 *
 * @param WP_Post $post Current post.
 * @return void
 */
function fc_render_meta_box( WP_Post $post ): void {
	wp_nonce_field( 'fc_meta_save', 'fc_meta_nonce' );

	echo '<div class="fc-meta-box">';

	foreach ( fc_meta_fields() as $key => $field ) {
		$value = (string) get_post_meta( $post->ID, $key, true );

		echo '<p class="fc-meta-box__field">';
		printf(
			'<label for="%1$s"><strong>%2$s</strong></label>',
			esc_attr( $key ),
			esc_html( $field['label'] )
		);

		if ( 'textarea' === $field['type'] ) {
			printf(
				'<textarea id="%1$s" name="%1$s" rows="%2$d" class="widefat">%3$s</textarea>',
				esc_attr( $key ),
				(int) $field['rows'],
				esc_textarea( $value )
			);
		} else {
			printf(
				'<input type="text" id="%1$s" name="%1$s" class="widefat" value="%2$s">',
				esc_attr( $key ),
				esc_attr( $value )
			);
		}

		if ( ! empty( $field['help'] ) ) {
			printf(
				'<span class="description">%s</span>',
				esc_html( $field['help'] )
			);
		}

		echo '</p>';
	}

	echo '</div>';
}

/**
 * Persist the detail meta box fields.
 *
 * @param int $post_id Post being saved.
 * @return void
 */
function fc_save_meta_box( int $post_id ): void {
	if ( ! isset( $_POST['fc_meta_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['fc_meta_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'fc_meta_save' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( fc_meta_fields() as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}

		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised on the next line by field type.
		$raw   = wp_unslash( $_POST[ $key ] );
		$value = 'textarea' === $field['type']
			? sanitize_textarea_field( $raw )
			: sanitize_text_field( $raw );

		update_post_meta( $post_id, $key, $value );
	}
}
