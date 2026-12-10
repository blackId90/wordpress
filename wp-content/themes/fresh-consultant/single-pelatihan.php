<?php
/**
 * Single pelatihan template.
 *
 * @package Fresh_Consultant
 */

get_header();
?>
<main id="primary" class="fc-main fc-detail">
	<?php
	while ( have_posts() ) :
		the_post();
		$fc_post_id  = get_the_ID();
		$fc_termasuk = fc_get_meta( $fc_post_id, '_fc_termasuk' );
		?>
		<section class="fc-detail-hero">
			<div class="fc-container fc-detail-hero__inner">
				<div class="fc-detail-hero__content">
					<h1 class="fc-detail-hero__title"><?php the_title(); ?></h1>
					<span class="fc-detail-hero__pill">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
							<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"></circle>
							<path d="m8.5 12 2.3 2.3 4.7-4.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path>
						</svg>
						<?php
						if ( '' !== trim( $fc_termasuk ) ) {
							echo esc_html( trim( $fc_termasuk ) );
						} else {
							esc_html_e( 'Termasuk Sertifikat', 'fresh-consultant' );
						}
						?>
					</span>
					<div class="fc-detail-hero__actions">
						<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( add_query_arg( 'pelatihan_id', $fc_post_id, home_url( '/pendaftaran/' ) ) ); ?>">
							<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
						</a>
					</div>
				</div>
				<div class="fc-detail-hero__media">
					<img class="fc-detail-hero__image" src="<?php echo esc_url( fc_asset( 'images/worker-detail.jpg' ) ); ?>" alt="" loading="eager">
				</div>
			</div>
		</section>

		<?php get_template_part( 'template-parts/single/info-bar', null, array( 'post_id' => $fc_post_id ) ); ?>

		<div class="fc-container">
			<?php get_template_part( 'template-parts/single/tabs' ); ?>

			<div class="fc-detail__layout">
				<div class="fc-detail__main">
					<section id="overview" class="fc-detail-section">
						<h2 class="fc-detail-section__title"><?php esc_html_e( 'Tentang Pelatihan', 'fresh-consultant' ); ?></h2>
						<div class="fc-detail-section__content">
							<?php the_content(); ?>
						</div>
					</section>

					<?php
					get_template_part( 'template-parts/single/accordion-modul', null, array( 'post_id' => $fc_post_id ) );
					get_template_part(
						'template-parts/single/list-card',
						null,
						array(
							'judul' => __( 'Persyaratan Peserta', 'fresh-consultant' ),
							'items' => fc_parse_lines( fc_get_meta( $fc_post_id, '_fc_persyaratan' ) ),
							'id'    => 'persyaratan',
						)
					);
					get_template_part(
						'template-parts/single/list-card',
						null,
						array(
							'judul' => __( 'Fasilitas', 'fresh-consultant' ),
							'items' => fc_parse_lines( fc_get_meta( $fc_post_id, '_fc_fasilitas' ) ),
							'id'    => 'fasilitas',
						)
					);
					get_template_part(
						'template-parts/single/list-card',
						null,
						array(
							'judul' => __( 'Training Method', 'fresh-consultant' ),
							'items' => fc_parse_lines( fc_get_meta( $fc_post_id, '_fc_metode_pelatihan' ) ),
							'id'    => 'training-method',
						)
					);
					get_template_part( 'template-parts/single/jadwal-table', null, array( 'post_id' => $fc_post_id ) );
					?>
				</div>

				<aside class="fc-detail__aside">
					<?php get_template_part( 'template-parts/single/sidebar-form', null, array( 'post_id' => $fc_post_id ) ); ?>
				</aside>
			</div>

			<?php get_template_part( 'template-parts/single/related', null, array( 'post_id' => $fc_post_id ) ); ?>
		</div>
	<?php endwhile; ?>
</main>
<?php
get_footer();
