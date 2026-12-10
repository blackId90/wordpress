<?php
/**
 * Generic check-list card.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_id    = isset( $args['id'] ) ? (string) $args['id'] : '';
$fc_judul = isset( $args['judul'] ) ? (string) $args['judul'] : '';
$fc_items = isset( $args['items'] ) && is_array( $args['items'] ) ? $args['items'] : array();

if ( empty( $fc_items ) ) {
	return;
}
?>
<section id="<?php echo esc_attr( $fc_id ); ?>" class="fc-detail-section">
	<?php if ( '' !== $fc_judul ) : ?>
		<h2 class="fc-detail-section__title"><?php echo esc_html( $fc_judul ); ?></h2>
	<?php endif; ?>
	<ul class="fc-check-list">
		<?php foreach ( $fc_items as $fc_item ) : ?>
			<li class="fc-check-list__item">
				<span class="fc-check-list__icon" aria-hidden="true">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" focusable="false"><path d="m5 12 4 4 10-10" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"></path></svg>
				</span>
				<span><?php echo esc_html( $fc_item ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
