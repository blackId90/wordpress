<?php
/**
 * Registration notice.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_notice = fc_get_notice();

if ( null === $fc_notice ) {
	return;
}
?>
<div class="fc-notice fc-notice--<?php echo esc_attr( $fc_notice['type'] ); ?>" role="status" aria-live="polite">
	<?php echo esc_html( $fc_notice['message'] ); ?>
</div>
