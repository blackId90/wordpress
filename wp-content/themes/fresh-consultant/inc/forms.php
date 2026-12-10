<?php
/**
 * Registration form validation, storage, and notices.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_post_fc_pendaftaran', 'fc_handle_registration_request' );
add_action( 'admin_post_nopriv_fc_pendaftaran', 'fc_handle_registration_request' );

/**
 * Labels for the stored registration fields.
 *
 * @return array<string, string>
 */
function fc_pendaftaran_meta_fields(): array {
	return array(
		'_fc_nama'            => __( 'Nama', 'fresh-consultant' ),
		'_fc_perusahaan'      => __( 'Perusahaan', 'fresh-consultant' ),
		'_fc_email'           => __( 'Email', 'fresh-consultant' ),
		'_fc_hp'              => __( 'No HP', 'fresh-consultant' ),
		'_fc_judul_pelatihan' => __( 'Pelatihan', 'fresh-consultant' ),
		'_fc_jumlah_peserta'  => __( 'Jumlah Peserta', 'fresh-consultant' ),
		'_fc_pesan'           => __( 'Pesan', 'fresh-consultant' ),
		'_fc_sumber'          => __( 'Sumber', 'fresh-consultant' ),
		'_fc_email_sent'      => __( 'Email Terkirim', 'fresh-consultant' ),
	);
}

/**
 * Map incoming field names to their meta keys.
 *
 * @return array<string, string>
 */
function fc_pendaftaran_field_map(): array {
	return array(
		'nama'            => '_fc_nama',
		'perusahaan'      => '_fc_perusahaan',
		'email'           => '_fc_email',
		'hp'              => '_fc_hp',
		'judul_pelatihan' => '_fc_judul_pelatihan',
		'jumlah_peserta'  => '_fc_jumlah_peserta',
		'pesan'           => '_fc_pesan',
	);
}

/**
 * Sanitise the raw registration data.
 *
 * @param array $data Raw data keyed by field name.
 * @return array<string, string>
 */
function fc_clean_pendaftaran_data( array $data ): array {
	$clean = array();

	foreach ( array_merge( array_keys( fc_pendaftaran_field_map() ), array( 'fc_website' ) ) as $key ) {
		$value = isset( $data[ $key ] ) ? (string) $data[ $key ] : '';

		$clean[ $key ] = 'pesan' === $key
			? sanitize_textarea_field( $value )
			: sanitize_text_field( $value );
	}

	$clean['jumlah_peserta'] = '' === $clean['jumlah_peserta'] ? '' : (string) absint( $clean['jumlah_peserta'] );

	return $clean;
}

/**
 * Validate registration data.
 *
 * @param array $data Clean data keyed by field name.
 * @return array<string, string> Field name => error message.
 */
function fc_validate_pendaftaran( array $data ): array {
	$errors = array();

	$required = array(
		'nama'            => __( 'Nama lengkap wajib diisi.', 'fresh-consultant' ),
		'perusahaan'      => __( 'Nama perusahaan wajib diisi.', 'fresh-consultant' ),
		'email'           => __( 'Email wajib diisi.', 'fresh-consultant' ),
		'hp'              => __( 'No HP wajib diisi.', 'fresh-consultant' ),
		'judul_pelatihan' => __( 'Judul pelatihan wajib diisi.', 'fresh-consultant' ),
	);

	foreach ( $required as $key => $message ) {
		if ( '' === trim( (string) ( $data[ $key ] ?? '' ) ) ) {
			$errors[ $key ] = $message;
		}
	}

	$email = (string) ( $data['email'] ?? '' );
	if ( '' !== $email && ! is_email( $email ) ) {
		$errors['email'] = __( 'Format email tidak valid.', 'fresh-consultant' );
	}

	$jumlah = (string) ( $data['jumlah_peserta'] ?? '' );
	if ( '' !== $jumlah && absint( $jumlah ) < 1 ) {
		$errors['jumlah_peserta'] = __( 'Jumlah peserta harus lebih dari 0.', 'fresh-consultant' );
	}

	if ( '' !== (string) ( $data['fc_website'] ?? '' ) ) {
		$errors['fc_website'] = __( 'Permintaan tidak valid.', 'fresh-consultant' );
	}

	return $errors;
}

/**
 * Send the admin notification email. Failures never block the submission.
 *
 * @param array $data Clean registration data.
 * @return bool
 */
function fc_send_pendaftaran_email( array $data ): bool {
	$subject = sprintf(
		/* translators: %s: pelatihan title. */
		__( '[Pendaftaran] %s', 'fresh-consultant' ),
		$data['judul_pelatihan']
	);

	$lines = array(
		sprintf( '%s: %s', __( 'Nama', 'fresh-consultant' ), $data['nama'] ),
		sprintf( '%s: %s', __( 'Perusahaan', 'fresh-consultant' ), $data['perusahaan'] ),
		sprintf( '%s: %s', __( 'Email', 'fresh-consultant' ), $data['email'] ),
		sprintf( '%s: %s', __( 'No HP', 'fresh-consultant' ), $data['hp'] ),
		sprintf( '%s: %s', __( 'Pelatihan', 'fresh-consultant' ), $data['judul_pelatihan'] ),
		sprintf( '%s: %s', __( 'Jumlah Peserta', 'fresh-consultant' ), $data['jumlah_peserta'] ),
		'',
		__( 'Pesan', 'fresh-consultant' ) . ':',
		$data['pesan'],
	);

	try {
		return (bool) wp_mail( get_option( 'admin_email' ), $subject, implode( "\n", $lines ) );
	} catch ( \Throwable $fc_error ) {
		unset( $fc_error );

		return false;
	}
}

/**
 * Persist one registration.
 *
 * @param array  $data   Clean registration data.
 * @param string $sumber Source page, `detail` or `pendaftaran`.
 * @return int New post ID, or 0 on failure.
 */
function fc_save_pendaftaran( array $data, string $sumber ): int {
	$sumber = in_array( $sumber, array( 'detail', 'pendaftaran' ), true ) ? $sumber : 'pendaftaran';

	$post_id = wp_insert_post(
		array(
			'post_type'    => FC_CPT_PENDAFTARAN,
			'post_status'  => 'private',
			'post_title'   => $data['nama'] . ' — ' . $data['perusahaan'],
			'post_content' => $data['pesan'],
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return 0;
	}

	foreach ( fc_pendaftaran_field_map() as $field => $meta_key ) {
		$value = 'email' === $field ? sanitize_email( $data[ $field ] ) : (string) $data[ $field ];
		update_post_meta( $post_id, $meta_key, $value );
	}

	update_post_meta( $post_id, '_fc_sumber', $sumber );
	update_post_meta( $post_id, '_fc_email_sent', fc_send_pendaftaran_email( $data ) ? '1' : '0' );

	return (int) $post_id;
}

/**
 * Validate and save one registration.
 *
 * @param array  $data   Raw registration data.
 * @param string $sumber Source page.
 * @return array{success: bool, errors: array<string, string>, id: int}
 */
function fc_handle_pendaftaran( array $data, string $sumber ): array {
	$clean  = fc_clean_pendaftaran_data( $data );
	$errors = fc_validate_pendaftaran( $clean );

	if ( ! empty( $errors ) ) {
		return array(
			'success' => false,
			'errors'  => $errors,
			'id'      => 0,
		);
	}

	$post_id = fc_save_pendaftaran( $clean, $sumber );

	if ( $post_id < 1 ) {
		return array(
			'success' => false,
			'errors'  => array( 'general' => __( 'Pendaftaran gagal disimpan.', 'fresh-consultant' ) ),
			'id'      => 0,
		);
	}

	return array(
		'success' => true,
		'errors'  => array(),
		'id'      => $post_id,
	);
}

/**
 * Return (and create when requested) the per-visitor notice token.
 *
 * @param bool $create Whether to create a token when missing.
 * @return string
 */
function fc_notice_token( bool $create = false ): string {
	$name = 'fc_notice';

	if ( isset( $_COOKIE[ $name ] ) ) {
		$token = sanitize_key( wp_unslash( $_COOKIE[ $name ] ) );

		if ( '' !== $token ) {
			return $token;
		}
	}

	if ( ! $create ) {
		return '';
	}

	$token  = wp_generate_password( 20, false, false );
	$path   = defined( 'COOKIEPATH' ) && COOKIEPATH ? COOKIEPATH : '/';
	$domain = defined( 'COOKIE_DOMAIN' ) && COOKIE_DOMAIN ? COOKIE_DOMAIN : '';

	setcookie( $name, $token, time() + HOUR_IN_SECONDS, $path, $domain, is_ssl(), true );
	$_COOKIE[ $name ] = $token;

	return $token;
}

/**
 * Store a notice for the next request.
 *
 * @param string $type    `success` or `error`.
 * @param string $message Notice text.
 * @return void
 */
function fc_set_notice( string $type, string $message ): void {
	$type = in_array( $type, array( 'success', 'error' ), true ) ? $type : 'error';
	$key  = fc_notice_token( true );

	if ( '' === $key ) {
		return;
	}

	set_transient(
		'fc_notice_' . $key,
		array(
			'type'    => $type,
			'message' => sanitize_text_field( $message ),
		),
		MINUTE_IN_SECONDS
	);
}

/**
 * Read and clear the stored notice.
 *
 * @return array{type: string, message: string}|null
 */
function fc_get_notice(): ?array {
	$key = fc_notice_token( false );

	if ( '' === $key ) {
		return null;
	}

	$notice = get_transient( 'fc_notice_' . $key );

	if ( ! is_array( $notice ) || empty( $notice['message'] ) ) {
		return null;
	}

	delete_transient( 'fc_notice_' . $key );

	return array(
		'type'    => isset( $notice['type'] ) ? (string) $notice['type'] : 'success',
		'message' => (string) $notice['message'],
	);
}

/**
 * Collect the registration fields from the current request.
 *
 * @return array<string, string>
 */
function fc_registration_request_data(): array {
	$keys = array_merge( array_keys( fc_pendaftaran_field_map() ), array( 'fc_website' ) );
	$data = array();

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- The caller verifies the nonce before reading.
	foreach ( $keys as $key ) {
		// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised by fc_clean_pendaftaran_data().
		$data[ $key ] = isset( $_POST[ $key ] ) ? wp_unslash( (string) $_POST[ $key ] ) : '';
	}
	// phpcs:enable WordPress.Security.NonceVerification.Missing

	return $data;
}

/**
 * Handle the admin-post registration submission.
 *
 * @return void
 */
function fc_handle_registration_request(): void {
	check_admin_referer( 'fc_pendaftaran', 'nonce' );

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified above.
	$sumber = isset( $_POST['sumber'] ) ? sanitize_key( wp_unslash( $_POST['sumber'] ) ) : 'pendaftaran';
	$result = fc_handle_pendaftaran( fc_registration_request_data(), $sumber );

	if ( $result['success'] ) {
		fc_set_notice( 'success', __( 'Pendaftaran berhasil dikirim.', 'fresh-consultant' ) );
	} else {
		$message = reset( $result['errors'] );
		fc_set_notice( 'error', $message ? $message : __( 'Pendaftaran gagal. Periksa kembali data Anda.', 'fresh-consultant' ) );
	}

	$referer = wp_get_referer();
	wp_safe_redirect( $referer ? $referer : home_url( '/' ) );
	exit;
}

/**
 * Return a registration JSON response.
 *
 * @return void
 */
function fc_ajax_pendaftaran(): void {
	check_ajax_referer( 'fc_pendaftaran', 'nonce' );

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Nonce verified above.
	$sumber = isset( $_POST['sumber'] ) ? sanitize_key( wp_unslash( $_POST['sumber'] ) ) : 'pendaftaran';
	$result = fc_handle_pendaftaran( fc_registration_request_data(), $sumber );

	if ( $result['success'] ) {
		wp_send_json_success(
			array(
				'id'      => $result['id'],
				'errors'  => array(),
				'message' => __( 'Pendaftaran berhasil dikirim.', 'fresh-consultant' ),
			)
		);
	}

	$message = reset( $result['errors'] );

	wp_send_json_error(
		array(
			'id'      => 0,
			'errors'  => $result['errors'],
			'message' => $message ? $message : __( 'Periksa kembali data Anda.', 'fresh-consultant' ),
		),
		400
	);
}
