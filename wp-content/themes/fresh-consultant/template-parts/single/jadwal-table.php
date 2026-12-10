<?php
/**
 * Schedule table.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : (int) get_the_ID();
$fc_rows    = fc_parse_jadwal( fc_get_meta( $fc_post_id, '_fc_jadwal' ) );
?>
<section id="jadwal" class="fc-detail-section">
	<h2 class="fc-detail-section__title"><?php esc_html_e( 'Jadwal Pelatihan Tersedia', 'fresh-consultant' ); ?></h2>
	<div class="fc-table-wrap">
		<table class="fc-jadwal">
			<caption class="screen-reader-text"><?php esc_html_e( 'Jadwal pelatihan tersedia', 'fresh-consultant' ); ?></caption>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Tanggal', 'fresh-consultant' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Tempat', 'fresh-consultant' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Kota', 'fresh-consultant' ); ?></th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $fc_rows ) ) : ?>
					<tr>
						<td colspan="3"><?php esc_html_e( 'Belum ada jadwal', 'fresh-consultant' ); ?></td>
					</tr>
				<?php else : ?>
					<?php foreach ( $fc_rows as $fc_row ) : ?>
						<tr>
							<td><?php echo esc_html( $fc_row['tanggal'] ); ?></td>
							<td><?php echo esc_html( $fc_row['tempat'] ); ?></td>
							<td><?php echo esc_html( $fc_row['kota'] ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
</section>
