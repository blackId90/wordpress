<?php
/**
 * Detail sidebar registration form.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : (int) get_the_ID();
$fc_title   = get_the_title( $fc_post_id );
?>
<form class="fc-sidebar-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
	<input type="hidden" name="action" value="fc_pendaftaran">
	<input type="hidden" name="sumber" value="detail">
	<?php wp_nonce_field( 'fc_pendaftaran', 'nonce' ); ?>

	<p class="fc-honeypot" aria-hidden="true">
		<label for="fc-website"><?php esc_html_e( 'Website', 'fresh-consultant' ); ?></label>
		<input type="text" id="fc-website" name="fc_website" tabindex="-1" autocomplete="off">
	</p>

	<h2 class="fc-sidebar-form__title"><?php esc_html_e( 'Daftar Pelatihan', 'fresh-consultant' ); ?></h2>

	<div class="fc-field">
		<label class="fc-field__label" for="fc-nama"><?php esc_html_e( 'Nama Lengkap', 'fresh-consultant' ); ?></label>
		<input class="fc-field__input" type="text" id="fc-nama" name="nama" required>
	</div>

	<div class="fc-field">
		<label class="fc-field__label" for="fc-perusahaan"><?php esc_html_e( 'Nama Perusahaan', 'fresh-consultant' ); ?></label>
		<input class="fc-field__input" type="text" id="fc-perusahaan" name="perusahaan" required>
	</div>

	<div class="fc-field">
		<label class="fc-field__label" for="fc-email"><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></label>
		<input class="fc-field__input" type="email" id="fc-email" name="email" required>
	</div>

	<div class="fc-field">
		<label class="fc-field__label" for="fc-hp"><?php esc_html_e( 'No HP', 'fresh-consultant' ); ?></label>
		<input class="fc-field__input" type="tel" id="fc-hp" name="hp" required>
	</div>

	<div class="fc-field">
		<label class="fc-field__label" for="fc-judul-pelatihan"><?php esc_html_e( 'Judul Pelatihan', 'fresh-consultant' ); ?></label>
		<input class="fc-field__input" type="text" id="fc-judul-pelatihan" name="judul_pelatihan" value="<?php echo esc_attr( $fc_title ); ?>" required>
	</div>

	<div class="fc-field">
		<label class="fc-field__label" for="fc-pesan"><?php esc_html_e( 'Pesan', 'fresh-consultant' ); ?></label>
		<textarea class="fc-field__input" id="fc-pesan" name="pesan" rows="4"></textarea>
	</div>

	<button class="fc-btn fc-btn--primary fc-sidebar-form__submit" type="submit"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></button>
</form>
