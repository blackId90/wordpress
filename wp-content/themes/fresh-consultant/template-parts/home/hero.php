<?php
/**
 * Home hero section.
 *
 * @package Fresh_Consultant
 */

?>
<section class="fc-hero">
	<div class="fc-hero__inner">
		<img class="fc-hero__image" src="<?php echo esc_url( fc_asset( 'images/hero-home.jpg' ) ); ?>" alt="<?php esc_attr_e( 'Peserta pelatihan konstruksi', 'fresh-consultant' ); ?>" width="1600" height="1060">
		<span class="fc-hero__shade" aria-hidden="true"></span>
		<div class="fc-container fc-hero__content">
			<p class="fc-hero__eyebrow"><?php esc_html_e( 'Program Pelatihan', 'fresh-consultant' ); ?></p>
			<h1 class="fc-hero__title"><?php esc_html_e( 'Kembangkan Kompetensi, Siapkan Diri untuk Tantangan Profesional', 'fresh-consultant' ); ?></h1>
		</div>
	</div>
</section>
