<?php
/**
 * Search overlay.
 *
 * @package Fresh_Consultant
 */

?>
<div class="fc-search-overlay" id="fc-search-overlay" hidden>
	<div class="fc-search-overlay__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Pencarian', 'fresh-consultant' ); ?>">
		<button class="fc-search-overlay__close" type="button" aria-label="<?php esc_attr_e( 'Tutup pencarian', 'fresh-consultant' ); ?>">&times;</button>
		<form class="fc-search-overlay__form" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
			<label class="screen-reader-text" for="fc-search-input"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
			<input id="fc-search-input" type="search" name="s" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kompetensi...', 'fresh-consultant' ); ?>" value="<?php echo esc_attr( get_search_query() ); ?>">
			<button type="submit" class="fc-btn fc-btn--primary"><?php esc_html_e( 'Cari', 'fresh-consultant' ); ?></button>
		</form>
	</div>
</div>
