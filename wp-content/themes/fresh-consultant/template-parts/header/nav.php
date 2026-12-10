<?php
/**
 * Primary navigation.
 *
 * @package Fresh_Consultant
 */

$fc_categories = get_terms(
	array(
		'taxonomy'   => FC_TAX_KATEGORI,
		'hide_empty' => false,
	)
);
?>
<nav class="fc-nav" aria-label="<?php esc_attr_e( 'Navigasi utama', 'fresh-consultant' ); ?>">
	<button class="fc-nav__toggle" type="button" aria-expanded="false" aria-controls="fc-primary-menu" aria-label="<?php esc_attr_e( 'Buka menu', 'fresh-consultant' ); ?>">
		<span></span><span></span><span></span>
	</button>
	<?php if ( has_nav_menu( 'primary' ) ) : ?>
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_id'        => 'fc-primary-menu',
				'menu_class'     => 'fc-nav__menu',
				'fallback_cb'    => false,
			)
		);
		?>
	<?php else : ?>
		<ul id="fc-primary-menu" class="fc-nav__menu">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></a></li>
			<li class="menu-item-has-children">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Pelatihan', 'fresh-consultant' ); ?></a>
				<?php if ( ! is_wp_error( $fc_categories ) && ! empty( $fc_categories ) ) : ?>
					<ul class="fc-nav__submenu">
						<?php foreach ( $fc_categories as $fc_category ) : ?>
							<li>
								<a href="<?php echo esc_url( home_url( '/?kategori=' . $fc_category->slug ) ); ?>">
									<?php echo esc_html( $fc_category->name ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</li>
			<li><a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/aktivitas/' ) ); ?>"><?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a></li>
		</ul>
	<?php endif; ?>
</nav>
