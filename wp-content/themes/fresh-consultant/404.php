<?php
/**
 * 404 template.
 *
 * @package Fresh_Consultant
 */

get_header();
?>
<main id="primary" class="fc-main fc-404">
	<div class="fc-container">
		<p class="fc-404__code" aria-hidden="true">404</p>
		<h1 class="fc-404__title"><?php esc_html_e( 'Halaman tidak ditemukan', 'fresh-consultant' ); ?></h1>
		<p class="fc-404__text"><?php esc_html_e( 'Halaman yang Anda cari tidak tersedia atau sudah dipindahkan.', 'fresh-consultant' ); ?></p>
		<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?></a>
	</div>
</main>
<?php
get_footer();
