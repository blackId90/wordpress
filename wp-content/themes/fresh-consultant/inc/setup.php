<?php
/**
 * Theme setup and asset registration.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build the URL of a file inside the theme's assets directory.
 *
 * @param string $path Path relative to the assets directory.
 * @return string Absolute theme asset URL.
 */
function fc_asset( string $path ): string {
	return get_template_directory_uri() . '/assets/' . ltrim( $path, '/' );
}

/**
 * Register theme supports and navigation menu locations.
 *
 * @return void
 */
function fc_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'fresh-consultant' ),
			'footer'  => __( 'Footer Menu', 'fresh-consultant' ),
		)
	);
}

/**
 * Enqueue front-end styles and scripts.
 *
 * @return void
 */
function fc_enqueue_assets(): void {
	wp_enqueue_style(
		'fc-style',
		get_stylesheet_uri(),
		array(),
		FC_THEME_VERSION
	);

	wp_enqueue_script(
		'fc-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		FC_THEME_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}

add_action( 'after_switch_theme', 'fc_bootstrap_site_content' );
