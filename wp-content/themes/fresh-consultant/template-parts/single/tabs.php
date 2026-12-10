<?php
/**
 * Detail anchor tabs.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_tabs = array(
	'overview'        => __( 'Overview', 'fresh-consultant' ),
	'kurikulum'       => __( 'Kurikulum', 'fresh-consultant' ),
	'persyaratan'     => __( 'Persyaratan', 'fresh-consultant' ),
	'fasilitas'       => __( 'Fasilitas', 'fresh-consultant' ),
	'training-method' => __( 'Training Method', 'fresh-consultant' ),
	'jadwal'          => __( 'Jadwal', 'fresh-consultant' ),
);
?>
<nav class="fc-detail-tabs" aria-label="<?php esc_attr_e( 'Navigasi detail pelatihan', 'fresh-consultant' ); ?>">
	<ul class="fc-detail-tabs__list">
		<?php $fc_index = 0; ?>
		<?php foreach ( $fc_tabs as $fc_anchor => $fc_label ) : ?>
			<li class="fc-detail-tabs__item">
				<a
					class="fc-detail-tabs__link<?php echo 0 === $fc_index ? ' is-active' : ''; ?>"
					href="#<?php echo esc_attr( $fc_anchor ); ?>"
					<?php echo 0 === $fc_index ? 'aria-current="true"' : ''; ?>
				>
					<?php echo esc_html( $fc_label ); ?>
				</a>
			</li>
			<?php ++$fc_index; ?>
		<?php endforeach; ?>
	</ul>
</nav>
