<?php
/**
 * Three-step registration wizard.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_prefill = isset( $args['judul'] ) ? (string) $args['judul'] : '';
?>
<form class="fc-wizard" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" data-fc-wizard data-fc-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
	<input type="hidden" name="action" value="fc_pendaftaran">
	<input type="hidden" name="sumber" value="pendaftaran">
	<?php wp_nonce_field( 'fc_pendaftaran', 'nonce' ); ?>

	<p class="fc-honeypot" aria-hidden="true">
		<label for="fc-reg-website"><?php esc_html_e( 'Website', 'fresh-consultant' ); ?></label>
		<input type="text" id="fc-reg-website" name="fc_website" tabindex="-1" autocomplete="off">
	</p>

	<div class="fc-wizard__step" data-fc-step="1">
		<h3 class="fc-wizard__title"><?php esc_html_e( 'Data Pelatihan', 'fresh-consultant' ); ?></h3>

		<?php
		get_template_part(
			'template-parts/form/field',
			null,
			array(
				'name'     => 'judul_pelatihan',
				'label'    => __( 'Judul Pelatihan', 'fresh-consultant' ),
				'value'    => $fc_prefill,
				'required' => true,
				'id'       => 'fc-reg-judul-pelatihan',
			)
		);
		get_template_part(
			'template-parts/form/field',
			null,
			array(
				'name'        => 'jumlah_peserta',
				'label'       => __( 'Jumlah Peserta', 'fresh-consultant' ),
				'type'        => 'number',
				'min'         => '1',
				'id'          => 'fc-reg-jumlah-peserta',
				'placeholder' => __( 'Opsional', 'fresh-consultant' ),
			)
		);
		get_template_part(
			'template-parts/form/field',
			null,
			array(
				'name'         => 'perusahaan',
				'label'        => __( 'Nama Perusahaan', 'fresh-consultant' ),
				'required'     => true,
				'autocomplete' => 'organization',
				'id'           => 'fc-reg-perusahaan',
			)
		);
		?>

		<div class="fc-wizard__actions">
			<button class="fc-btn fc-btn--primary" type="button" data-fc-next><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></button>
		</div>
	</div>

	<div class="fc-wizard__step" data-fc-step="2">
		<h3 class="fc-wizard__title"><?php esc_html_e( 'Data Peserta', 'fresh-consultant' ); ?></h3>

		<?php
		get_template_part(
			'template-parts/form/field',
			null,
			array(
				'name'         => 'nama',
				'label'        => __( 'Nama Lengkap', 'fresh-consultant' ),
				'required'     => true,
				'autocomplete' => 'name',
				'id'           => 'fc-reg-nama',
			)
		);
		get_template_part(
			'template-parts/form/field',
			null,
			array(
				'name'         => 'email',
				'label'        => __( 'Email', 'fresh-consultant' ),
				'type'         => 'email',
				'required'     => true,
				'autocomplete' => 'email',
				'id'           => 'fc-reg-email',
			)
		);
		get_template_part(
			'template-parts/form/field',
			null,
			array(
				'name'         => 'hp',
				'label'        => __( 'No HP', 'fresh-consultant' ),
				'type'         => 'tel',
				'required'     => true,
				'autocomplete' => 'tel',
				'id'           => 'fc-reg-hp',
			)
		);
		get_template_part(
			'template-parts/form/field',
			null,
			array(
				'name'  => 'pesan',
				'label' => __( 'Pesan', 'fresh-consultant' ),
				'type'  => 'textarea',
				'id'    => 'fc-reg-pesan',
			)
		);
		?>

		<div class="fc-wizard__actions">
			<button class="fc-btn fc-btn--ghost" type="button" data-fc-prev><?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?></button>
			<button class="fc-btn fc-btn--primary" type="button" data-fc-next><?php esc_html_e( 'Selanjutnya', 'fresh-consultant' ); ?></button>
		</div>
	</div>

	<div class="fc-wizard__step" data-fc-step="3">
		<h3 class="fc-wizard__title"><?php esc_html_e( 'Ringkasan', 'fresh-consultant' ); ?></h3>
		<dl class="fc-wizard__summary" data-fc-summary></dl>

		<div class="fc-wizard__actions">
			<button class="fc-btn fc-btn--ghost" type="button" data-fc-prev><?php esc_html_e( 'Sebelumnya', 'fresh-consultant' ); ?></button>
			<button class="fc-btn fc-btn--primary" type="submit"><?php esc_html_e( 'Kirim Pendaftaran', 'fresh-consultant' ); ?></button>
		</div>
	</div>
</form>
