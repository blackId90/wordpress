<?php
/**
 * AJAX filter endpoint.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_ajax_fc_filter', 'fc_ajax_filter' );
add_action( 'wp_ajax_nopriv_fc_filter', 'fc_ajax_filter' );
add_action( 'wp_ajax_fc_pendaftaran', 'fc_ajax_pendaftaran' );
add_action( 'wp_ajax_nopriv_fc_pendaftaran', 'fc_ajax_pendaftaran' );

/**
 * Return fresh markup for both home sections.
 *
 * @return void
 */
function fc_ajax_filter(): void {
	check_ajax_referer( 'fc_filter', 'nonce' );

	$params = fc_get_filter_params();

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Nonce verified above by check_ajax_referer().
	$sert_paged = isset( $_POST['sert_paged'] ) ? max( 1, absint( wp_unslash( $_POST['sert_paged'] ) ) ) : 1;
	$non_paged  = isset( $_POST['non_paged'] ) ? max( 1, absint( wp_unslash( $_POST['non_paged'] ) ) ) : 1;
	// phpcs:enable WordPress.Security.NonceVerification.Missing

	$sert = fc_build_pelatihan_query( fc_jenis_slug( true ), $sert_paged, $params );
	$non  = fc_build_pelatihan_query( fc_jenis_slug( false ), $non_paged, $params );

	wp_send_json_success(
		array(
			'html_sert'  => fc_render_cards( $sert ),
			'html_non'   => fc_render_cards( $non ),
			'pag_sert'   => fc_pagination( (int) $sert->max_num_pages, $sert_paged, 'sert_paged' ),
			'pag_non'    => fc_pagination( (int) $non->max_num_pages, $non_paged, 'non_paged' ),
			'count_sert' => (int) $sert->found_posts,
			'count_non'  => (int) $non->found_posts,
		)
	);
}
