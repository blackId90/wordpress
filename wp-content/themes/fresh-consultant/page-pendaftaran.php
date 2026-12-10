<?php
/**
 * Registration page template.
 *
 * Template Name: Pendaftaran
 *
 * @package Fresh_Consultant
 */

get_header();

$fc_prefill = '';

// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Read-only prefill for the form.
if ( isset( $_GET['pelatihan_id'] ) ) {
	$fc_prefill = get_the_title( absint( wp_unslash( $_GET['pelatihan_id'] ) ) );
}

if ( '' === $fc_prefill && isset( $_GET['judul_pelatihan'] ) ) {
	$fc_prefill = sanitize_text_field( wp_unslash( $_GET['judul_pelatihan'] ) );
}
// phpcs:enable WordPress.Security.NonceVerification.Recommended
?>
<main id="primary" class="fc-main fc-registration">
	<div class="fc-container">
		<div class="fc-registration__grid">
			<aside class="fc-registration__panel">
				<p class="fc-registration__eyebrow"><?php esc_html_e( 'Pendaftaran', 'fresh-consultant' ); ?></p>
				<h1 class="fc-registration__title"><?php esc_html_e( 'Daftar Pelatihan', 'fresh-consultant' ); ?></h1>
				<p class="fc-registration__lead"><?php esc_html_e( 'Lengkapi data berikut. Tim kami akan menghubungi Anda untuk konfirmasi jadwal dan biaya.', 'fresh-consultant' ); ?></p>
				<div class="fc-registration__media">
					<img src="<?php echo esc_url( fc_asset( 'images/worker-registration.jpg' ) ); ?>" alt="" loading="lazy">
				</div>
			</aside>

			<div class="fc-registration__content">
				<?php get_template_part( 'template-parts/form/notice' ); ?>
				<h2 class="fc-registration__heading"><?php esc_html_e( 'Formulir Pendaftaran', 'fresh-consultant' ); ?></h2>

				<div class="fc-form-success" data-fc-success hidden>
					<span class="fc-form-success__icon" aria-hidden="true">
						<svg width="26" height="26" viewBox="0 0 24 24" fill="none" focusable="false"><path d="m5 12 4 4 10-10" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg>
					</span>
					<h2 class="fc-form-success__title"><?php esc_html_e( 'Pendaftaran Terkirim', 'fresh-consultant' ); ?></h2>
					<p class="fc-form-success__text"><?php esc_html_e( 'Terima kasih. Tim kami akan menghubungi Anda segera.', 'fresh-consultant' ); ?></p>
					<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?></a>
				</div>

				<?php get_template_part( 'template-parts/form/registration-wizard', null, array( 'judul' => $fc_prefill ) ); ?>
			</div>
		</div>

		<div class="fc-toast" data-fc-toast role="status" aria-live="polite" hidden></div>
	</div>
</main>
<?php
get_footer();
