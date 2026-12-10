<?php
/**
 * Related pelatihan cards.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : (int) get_the_ID();
$fc_terms   = get_the_terms( $fc_post_id, FC_TAX_KATEGORI );
$fc_term_id = 0;

if ( ! is_wp_error( $fc_terms ) && ! empty( $fc_terms ) ) {
	$fc_term_id = (int) $fc_terms[0]->term_id;
}

$fc_query_args = array(
	'post_type'           => FC_CPT_PELATIHAN,
	'posts_per_page'      => 3,
	'post__not_in'        => array( $fc_post_id ),
	'ignore_sticky_posts' => true,
);

if ( $fc_term_id > 0 ) {
	$fc_query_args['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Small related query, bounded by posts_per_page.
		array(
			'taxonomy' => FC_TAX_KATEGORI,
			'field'    => 'term_id',
			'terms'    => $fc_term_id,
		),
	);
}

$fc_related = new WP_Query( $fc_query_args );

if ( ! $fc_related->have_posts() && $fc_term_id > 0 ) {
	unset( $fc_query_args['tax_query'] );
	$fc_related = new WP_Query( $fc_query_args );
}

if ( ! $fc_related->have_posts() ) {
	return;
}
?>
<section class="fc-detail-section fc-related">
	<h2 class="fc-detail-section__title"><?php esc_html_e( 'Pelatihan yang Mungkin Anda Butuhkan', 'fresh-consultant' ); ?></h2>
	<div class="fc-grid fc-grid--related">
		<?php
		foreach ( $fc_related->posts as $fc_related_post ) {
			echo fc_render_pelatihan_card( (int) $fc_related_post->ID, false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Card markup is escaped by the renderer.
		}
		?>
	</div>
</section>
<?php
wp_reset_postdata();
