<?php
/**
 * Curriculum accordion.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : (int) get_the_ID();
$fc_groups  = fc_parse_modul( fc_get_meta( $fc_post_id, '_fc_modul' ) );

if ( empty( $fc_groups ) ) {
	return;
}
?>
<section id="kurikulum" class="fc-detail-section">
	<h2 class="fc-detail-section__title"><?php esc_html_e( 'Kurikulum Pelatihan', 'fresh-consultant' ); ?></h2>
	<div class="fc-accordion" data-fc-accordion>
		<?php foreach ( $fc_groups as $fc_index => $fc_group ) : ?>
			<?php $fc_panel_id = 'fc-modul-' . (int) $fc_index; ?>
			<div class="fc-accordion__item">
				<h3 class="fc-accordion__heading">
					<button
						class="fc-accordion__trigger"
						type="button"
						aria-expanded="<?php echo 0 === $fc_index ? 'true' : 'false'; ?>"
						aria-controls="<?php echo esc_attr( $fc_panel_id ); ?>"
					>
						<span><?php echo esc_html( $fc_group['judul'] ); ?></span>
						<span class="fc-accordion__icon" aria-hidden="true"></span>
					</button>
				</h3>
				<div class="fc-accordion__panel" id="<?php echo esc_attr( $fc_panel_id ); ?>">
					<?php if ( ! empty( $fc_group['items'] ) ) : ?>
						<ul class="fc-accordion__list">
							<?php foreach ( $fc_group['items'] as $fc_item ) : ?>
								<li><?php echo esc_html( $fc_item ); ?></li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
</section>
