<?php
/**
 * Home search and filter bar.
 *
 * @package Fresh_Consultant
 */

$fc_params = fc_get_filter_params();

$fc_term_options = static function ( string $taxonomy ): array {
	$terms   = get_terms(
		array(
			'taxonomy'   => $taxonomy,
			'hide_empty' => false,
		)
	);
	$options = array();

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$options[ $term->slug ] = $term->name;
		}
	}

	return $options;
};
?>
<div class="fc-container fc-filter">
	<form class="fc-filter__form" id="fc-filter-form" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" data-fc-ajax="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
		<?php wp_nonce_field( 'fc_filter', 'nonce', false ); ?>
		<div class="fc-filter__search">
			<span class="fc-filter__search-icon" aria-hidden="true">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" focusable="false">
					<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"></circle>
					<line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
				</svg>
			</span>
			<label class="screen-reader-text" for="fc-filter-s"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
			<input id="fc-filter-s" type="search" name="s" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>" value="<?php echo esc_attr( $fc_params['s'] ); ?>">
			<button type="submit" class="fc-btn fc-btn--primary"><?php esc_html_e( 'Cari Pelatihan', 'fresh-consultant' ); ?></button>
		</div>

		<div class="fc-filter__row">
			<?php
			fc_render_select( 'kategori', __( 'Kategori', 'fresh-consultant' ), $fc_term_options( FC_TAX_KATEGORI ), $fc_params['kategori'], __( 'Kategori', 'fresh-consultant' ) );
			fc_render_select( 'metode', __( 'Metode', 'fresh-consultant' ), $fc_term_options( FC_TAX_METODE ), $fc_params['metode'], __( 'Metode', 'fresh-consultant' ) );
			fc_render_select( 'jenis', __( 'Sertifikasi', 'fresh-consultant' ), $fc_term_options( FC_TAX_JENIS ), $fc_params['jenis'], __( 'Sertifikasi', 'fresh-consultant' ) );
			fc_render_select( 'lokasi', __( 'Lokasi', 'fresh-consultant' ), $fc_term_options( FC_TAX_LOKASI ), $fc_params['lokasi'], __( 'Lokasi', 'fresh-consultant' ) );
			fc_render_select(
				'urutkan',
				__( 'Urutkan', 'fresh-consultant' ),
				array(
					'terbaru' => __( 'Terbaru', 'fresh-consultant' ),
					'terlama' => __( 'Terlama', 'fresh-consultant' ),
					'judul'   => __( 'Judul A-Z', 'fresh-consultant' ),
				),
				$fc_params['urutkan']
			);
			?>
			<span class="fc-filter__status" role="status" aria-live="polite"></span>
		</div>
	</form>
</div>
