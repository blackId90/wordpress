<?php
/**
 * Site header.
 *
 * @package Fresh_Consultant
 */

$fc_transparent = is_front_page();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="fc-skip-link" href="#primary"><?php esc_html_e( 'Lewati ke konten', 'fresh-consultant' ); ?></a>
<header class="fc-header<?php echo $fc_transparent ? ' fc-header--transparent' : ''; ?>">
	<div class="fc-container fc-header__inner">
		<a class="fc-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
			<span class="fc-logo__fresh">FRESH</span>
			<span class="fc-logo__consultant">Consultant</span>
		</a>
		<?php get_template_part( 'template-parts/header/nav' ); ?>
		<div class="fc-header__actions">
			<button class="fc-icon-btn fc-search-toggle" type="button" aria-expanded="false" aria-controls="fc-search-overlay" aria-label="<?php esc_attr_e( 'Buka pencarian', 'fresh-consultant' ); ?>">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
					<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"></circle>
					<line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
				</svg>
			</button>
			<a class="fc-btn fc-btn--primary fc-header__cta" href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
		</div>
	</div>
</header>
<?php get_template_part( 'template-parts/header/search-overlay' ); ?>
