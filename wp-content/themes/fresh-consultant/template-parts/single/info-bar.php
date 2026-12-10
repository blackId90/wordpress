<?php
/**
 * Detail info bar.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : (int) get_the_ID();
$fc_meta    = fc_card_meta( $fc_post_id );

$fc_items = array(
	array(
		'label' => __( 'Tanggal', 'fresh-consultant' ),
		'value' => $fc_meta['tanggal'],
		'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2" stroke="currentColor" stroke-width="1.8"></rect><path d="M3 9h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path></svg>',
	),
	array(
		'label' => __( 'Metode', 'fresh-consultant' ),
		'value' => $fc_meta['metode'],
		'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><rect x="3" y="4" width="18" height="13" rx="2" stroke="currentColor" stroke-width="1.8"></rect><path d="M8 21h8M12 17v4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"></path></svg>',
	),
	array(
		'label' => __( 'Lokasi', 'fresh-consultant' ),
		'value' => $fc_meta['lokasi'],
		'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false"><path d="M12 21s7-5.4 7-11a7 7 0 1 0-14 0c0 5.6 7 11 7 11Z" stroke="currentColor" stroke-width="1.8"></path><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.8"></circle></svg>',
	),
);

$fc_items = array_values(
	array_filter(
		$fc_items,
		static function ( $item ) {
			return '' !== $item['value'];
		}
	)
);

if ( empty( $fc_items ) ) {
	return;
}
?>
<div class="fc-detail-info">
	<div class="fc-container">
		<ul class="fc-detail-info__list">
			<?php foreach ( $fc_items as $fc_item ) : ?>
				<li class="fc-detail-info__item">
					<span class="fc-detail-info__icon"><?php echo $fc_item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG markup. ?></span>
					<span class="fc-detail-info__text">
						<span class="fc-detail-info__label screen-reader-text"><?php echo esc_html( $fc_item['label'] ); ?></span>
						<span class="fc-detail-info__value"><?php echo esc_html( $fc_item['value'] ); ?></span>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</div>
