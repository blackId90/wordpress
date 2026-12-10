<?php
/**
 * Starter site content created when the theme is activated.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create the starter pages, front-page settings, and primary menu.
 *
 * Idempotent: existing pages are reused by slug and menu items are added only
 * when the menu is still empty.
 *
 * @return void
 */
function fc_bootstrap_site_content(): void {
	$pages = array(
		'home'         => array(
			'title'   => __( 'Home', 'fresh-consultant' ),
			'content' => '',
		),
		'pendaftaran'  => array(
			'title'   => __( 'Pendaftaran', 'fresh-consultant' ),
			'content' => __( 'Formulir pendaftaran pelatihan Fresh Consultant.', 'fresh-consultant' ),
		),
		'tentang-kami' => array(
			'title'   => __( 'Tentang Kami', 'fresh-consultant' ),
			'content' => __( 'Fresh Consultant membantu perusahaan membangun budaya keselamatan dan kompetensi kerja.', 'fresh-consultant' ),
		),
		'artikel'      => array(
			'title'   => __( 'Artikel', 'fresh-consultant' ),
			'content' => '',
		),
		'aktivitas'    => array(
			'title'   => __( 'Aktivitas', 'fresh-consultant' ),
			'content' => __( 'Dokumentasi kegiatan pelatihan dan konsultasi Fresh Consultant.', 'fresh-consultant' ),
		),
		'kontak'       => array(
			'title'   => __( 'Kontak', 'fresh-consultant' ),
			'content' => __( 'Hubungi Fresh Consultant untuk konsultasi pelatihan dan sertifikasi.', 'fresh-consultant' ),
		),
	);

	$ids = array();

	foreach ( $pages as $slug => $page ) {
		$existing = get_page_by_path( $slug, OBJECT, 'page' );

		if ( $existing ) {
			$ids[ $slug ] = (int) $existing->ID;
			continue;
		}

		$page_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_status'  => 'publish',
				'post_title'   => $page['title'],
				'post_name'    => $slug,
				'post_content' => $page['content'],
			)
		);

		if ( ! is_wp_error( $page_id ) ) {
			$ids[ $slug ] = (int) $page_id;
		}
	}

	if ( isset( $ids['pendaftaran'] ) ) {
		update_post_meta( $ids['pendaftaran'], '_wp_page_template', 'page-pendaftaran.php' );
	}

	if ( isset( $ids['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $ids['home'] );
	}

	if ( isset( $ids['artikel'] ) ) {
		update_option( 'page_for_posts', $ids['artikel'] );
	}

	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
		flush_rewrite_rules( false );
	}

	fc_bootstrap_primary_menu( $ids );
}

/**
 * Create and assign the primary navigation menu.
 *
 * @param array<string, int> $ids Page slug => page ID.
 * @return void
 */
function fc_bootstrap_primary_menu( array $ids ): void {
	$menu    = wp_get_nav_menu_object( 'Primary' );
	$menu_id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu( 'Primary' );

	if ( $menu_id < 1 ) {
		return;
	}

	$items = wp_get_nav_menu_items( $menu_id );

	if ( empty( $items ) ) {
		$entries = array(
			array(
				'title' => __( 'Beranda', 'fresh-consultant' ),
				'url'   => home_url( '/' ),
			),
			array(
				'title' => __( 'Tentang Kami', 'fresh-consultant' ),
				'page'  => 'tentang-kami',
			),
			array(
				'title' => __( 'Pelatihan', 'fresh-consultant' ),
				'url'   => home_url( '/' ),
			),
			array(
				'title' => __( 'Artikel', 'fresh-consultant' ),
				'page'  => 'artikel',
			),
			array(
				'title' => __( 'Aktivitas', 'fresh-consultant' ),
				'page'  => 'aktivitas',
			),
			array(
				'title' => __( 'Kontak', 'fresh-consultant' ),
				'page'  => 'kontak',
			),
		);

		foreach ( $entries as $entry ) {
			$args = array(
				'menu-item-title'  => $entry['title'],
				'menu-item-status' => 'publish',
			);

			if ( isset( $entry['url'] ) ) {
				$args['menu-item-url'] = $entry['url'];
			} elseif ( isset( $entry['page'], $ids[ $entry['page'] ] ) ) {
				$args['menu-item-object-id'] = $ids[ $entry['page'] ];
				$args['menu-item-object']    = 'page';
				$args['menu-item-type']      = 'post_type';
			}

			wp_update_nav_menu_item( $menu_id, 0, $args );
		}
	}

	$locations            = (array) get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}
