<?php
/**
 * One article card.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$fc_post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : (int) get_the_ID();
$fc_link    = get_permalink( $fc_post_id );
$fc_title   = get_the_title( $fc_post_id );
$fc_date    = get_the_date( '', $fc_post_id );
$fc_excerpt = get_the_excerpt( $fc_post_id );
$fc_thumb   = get_the_post_thumbnail(
	$fc_post_id,
	'medium',
	array(
		'class'   => 'fc-post-card__img',
		'loading' => 'lazy',
	)
);
?>
<article <?php post_class( 'fc-post-card', $fc_post_id ); ?>>
	<?php if ( '' !== $fc_thumb ) : ?>
		<a class="fc-post-card__media" href="<?php echo esc_url( $fc_link ); ?>" tabindex="-1" aria-hidden="true">
			<?php echo $fc_thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Core-generated image markup. ?>
		</a>
	<?php endif; ?>
	<div class="fc-post-card__body">
		<p class="fc-post-card__date"><?php echo esc_html( $fc_date ); ?></p>
		<h2 class="fc-post-card__title"><a href="<?php echo esc_url( $fc_link ); ?>"><?php echo esc_html( $fc_title ); ?></a></h2>
		<p class="fc-post-card__excerpt"><?php echo esc_html( $fc_excerpt ); ?></p>
	</div>
</article>
