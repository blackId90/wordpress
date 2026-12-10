<?php
/**
 * Site footer.
 *
 * @package Fresh_Consultant
 */

?>
<footer class="fc-footer">
	<div class="fc-container fc-footer__grid">
		<div class="fc-footer__brand">
			<a class="fc-logo fc-logo--footer" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
				<span class="fc-logo__fresh">FRESH</span>
				<span class="fc-logo__consultant">Consultant</span>
			</a>
			<div class="fc-footer__meta">
				<p class="fc-footer__company">PT FRESH GALANG MANDIRI</p>
				<p class="fc-footer__address">No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162</p>
				<div class="fc-footer__badges">
					<div class="fc-footer__badge-group">
						<p><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></p>
						<img src="<?php echo esc_url( fc_asset( 'images/badge-alpk3.svg' ) ); ?>" alt="<?php esc_attr_e( 'Terdaftar di ALPK3 Indonesia', 'fresh-consultant' ); ?>" width="150" height="46">
					</div>
					<div class="fc-footer__badge-group">
						<p><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></p>
						<div class="fc-footer__badge-row">
							<img src="<?php echo esc_url( fc_asset( 'images/badge-iso-9001.svg' ) ); ?>" alt="<?php esc_attr_e( 'Tersertifikasi ISO 9001:2015', 'fresh-consultant' ); ?>" width="42" height="42">
							<img src="<?php echo esc_url( fc_asset( 'images/badge-iso-45001.svg' ) ); ?>" alt="<?php esc_attr_e( 'Tersertifikasi ISO 45001:2018', 'fresh-consultant' ); ?>" width="42" height="42">
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="fc-footer__col">
			<h2 class="fc-footer__title"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h2>
			<ul class="fc-footer__links">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Beranda', 'fresh-consultant' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/tentang-kami/' ) ); ?>"><?php esc_html_e( 'Tentang Kami', 'fresh-consultant' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/artikel/' ) ); ?>"><?php esc_html_e( 'Artikel', 'fresh-consultant' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/aktivitas/' ) ); ?>"><?php esc_html_e( 'Aktivitas', 'fresh-consultant' ); ?></a></li>
			</ul>
		</div>

		<div class="fc-footer__col">
			<h2 class="fc-footer__title"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h2>
			<ul class="fc-footer__contact">
				<li>
					<span class="fc-footer__icon" aria-hidden="true">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M6.6 10.8a15 15 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11 11 0 0 0 3.4.55 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.2.2 2.3.55 3.4a1 1 0 0 1-.25 1l-2.2 2.4z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"></path></svg>
					</span>
					<span>
						<a href="<?php echo esc_url( home_url( '/kontak/' ) ); ?>"><?php esc_html_e( 'Kontak', 'fresh-consultant' ); ?></a><br>
						<a href="tel:+622744221986">(0274) 422-1986</a>
					</span>
				</li>
				<li>
					<span class="fc-footer__icon" aria-hidden="true">
						<svg width="20" height="20" viewBox="0 0 24 24" fill="none"><rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor" stroke-width="1.6"></rect><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.6"></path></svg>
					</span>
					<span>
						<?php esc_html_e( 'Email', 'fresh-consultant' ); ?><br>
						<a href="mailto:fresh.consultant@yahoo.com">fresh.consultant@yahoo.com</a>
					</span>
				</li>
			</ul>
		</div>
	</div>

	<div class="fc-container fc-footer__bottom">
		<p><?php esc_html_e( 'Copyright 2026. PT FRESH GALANG MANDIRI', 'fresh-consultant' ); ?></p>
		<ul class="fc-footer__social" aria-label="<?php esc_attr_e( 'Media sosial', 'fresh-consultant' ); ?>">
			<li><a href="https://www.linkedin.com/" aria-label="LinkedIn"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5A2.5 2.5 0 1 0 5 8.5a2.5 2.5 0 0 0-.02-5zM3 9h4v12H3zM9 9h3.8v1.7h.05c.53-1 1.83-2.05 3.77-2.05 4 0 4.38 2.5 4.38 5.75V21h-4v-5.55c0-1.32-.03-3.02-1.84-3.02-1.84 0-2.12 1.44-2.12 2.92V21H9z"></path></svg></a></li>
			<li><a href="https://www.instagram.com/" aria-label="Instagram"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="3" width="18" height="18" rx="5"></rect><circle cx="12" cy="12" r="4"></circle><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"></circle></svg></a></li>
			<li><a href="https://www.facebook.com/" aria-label="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M14 9h3V5h-3c-2.2 0-4 1.8-4 4v2H7v4h3v6h4v-6h3l1-4h-4V9.5c0-.3.2-.5.5-.5z"></path></svg></a></li>
			<li><a href="https://www.youtube.com/" aria-label="YouTube"><svg width="18" height="18" viewBox="0 0 24 24" fill="none"><rect x="3" y="6" width="18" height="12" rx="4" fill="currentColor"></rect><path d="m10 9 5 3-5 3z" fill="#fff"></path></svg></a></li>
			<li><a href="https://www.tiktok.com/" aria-label="TikTok"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M15 3h-3v11.5a2.5 2.5 0 1 1-2.5-2.5c.18 0 .35.02.5.06V9a5.5 5.5 0 1 0 5 5.47V9.2c.9.6 2 1 3.1 1V7.1A3.6 3.6 0 0 1 15 4.2z"></path></svg></a></li>
		</ul>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
