<?php
/**
 * Grid section for one certification group.
 *
 * @package Fresh_Consultant
 *
 * @var array $args Section arguments.
 */

$args = wp_parse_args(
	$args ?? array(),
	array(
		'judul'      => '',
		'jenis'      => '',
		'paged'      => 1,
		'param'      => 'sert_paged',
		'background' => '',
	)
);

$fc_key   = 'non_paged' === $args['param'] ? 'non' : 'sert';
$fc_query = fc_build_pelatihan_query( $args['jenis'], (int) $args['paged'], fc_get_filter_params() );
?>
<section class="fc-section <?php echo esc_attr( $args['background'] ); ?>">
	<div class="fc-container">
		<h2 class="fc-section__title"><?php echo esc_html( $args['judul'] ); ?></h2>
		<div id="fc-section-<?php echo esc_attr( $fc_key ); ?>" class="fc-grid">
			<?php
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside fc_render_cards().
			echo fc_render_cards( $fc_query );
			?>
		</div>
		<div id="fc-pagination-<?php echo esc_attr( $fc_key ); ?>" class="fc-pagination">
			<?php
			// phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built by paginate_links().
			echo fc_pagination( (int) $fc_query->max_num_pages, (int) $args['paged'], $args['param'] );
			?>
		</div>
	</div>
</section>
