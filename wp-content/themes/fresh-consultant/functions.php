<?php
/**
 * Fresh Consultant theme bootstrap.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'FC_THEME_VERSION', '1.0.2' );

require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/cpt.php';
require_once get_template_directory() . '/inc/taxonomies.php';
require_once get_template_directory() . '/inc/meta.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/query.php';
require_once get_template_directory() . '/inc/ajax.php';
require_once get_template_directory() . '/inc/forms.php';
require_once get_template_directory() . '/inc/bootstrap.php';
require_once get_template_directory() . '/inc/seed.php';

add_action( 'after_setup_theme', 'fc_setup' );
add_action( 'wp_enqueue_scripts', 'fc_enqueue_assets' );
add_action( 'init', 'fc_register_post_types' );
add_action( 'init', 'fc_register_taxonomies' );
add_action( 'after_switch_theme', 'fc_maybe_create_default_terms' );
