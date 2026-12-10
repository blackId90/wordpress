<?php
/**
 * Search results.
 *
 * @package Fresh_Consultant
 */

get_header();

global $wp_query;

$fc_total    = (int) $wp_query->found_posts;
$fc_results  = isset( $wp_query->posts ) ? (array) $wp_query->posts : array();
$fc_training = array();
$fc_articles = array();

foreach ( $fc_results as $fc_item ) {
	if ( FC_CPT_PELATIHAN === $fc_item->post_type ) {
		$fc_training[] = $fc_item;
	} else {
		$fc_articles[] = $fc_item;
	}
}
?>
<main id="primary" class="fc-main fc-search">
	<div class="fc-container">
		<header class="fc-page-head">
			<h1 class="fc-page-head__title"><?php esc_html_e( 'Hasil Pencarian', 'fresh-consultant' ); ?></h1>
			<p class="fc-page-head__description">
				<?php
				printf(
					/* translators: %s: number of results. */
					esc_html__( '%s hasil ditemukan', 'fresh-consultant' ),
					esc_html( number_format_i18n( $fc_total ) )
				);
				?>
				<?php if ( '' !== get_search_query() ) : ?>
					<?php esc_html_e( 'untuk', 'fresh-consultant' ); ?>
					<strong>&ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</strong>
				<?php endif; ?>
			</p>
		</header>

		<?php if ( empty( $fc_training ) && empty( $fc_articles ) ) : ?>
			<p class="fc-empty"><?php esc_html_e( 'Tidak ada hasil. Coba kata kunci lain.', 'fresh-consultant' ); ?></p>
			<?php get_search_form(); ?>
		<?php else : ?>
			<?php if ( ! empty( $fc_training ) ) : ?>
				<section class="fc-search__section">
					<h2 class="fc-detail-section__title"><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?></h2>
					<div class="fc-grid">
						<?php
						foreach ( $fc_training as $fc_training_item ) {
							echo fc_render_pelatihan_card( (int) $fc_training_item->ID, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Card markup is escaped by the renderer.
						}
						?>
					</div>
				</section>
			<?php endif; ?>

			<?php if ( ! empty( $fc_articles ) ) : ?>
				<section class="fc-search__section">
					<h2 class="fc-detail-section__title"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></h2>
					<div class="fc-post-list">
						<?php
						foreach ( $fc_articles as $fc_article ) {
							get_template_part( 'template-parts/content/post-card', null, array( 'post_id' => (int) $fc_article->ID ) );
						}
						?>
					</div>
				</section>
			<?php endif; ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
