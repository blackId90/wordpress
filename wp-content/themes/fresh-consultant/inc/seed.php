<?php
// phpcs:ignoreFile WordPress.Files.FileName.InvalidClassFileName -- Plan requires this command file at inc/seed.php.
/**
 * Demo content seeder.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	/**
	 * Seed demo pelatihan content.
	 */
	class FC_Seed_Command {

		/**
		 * Create 60 Sertifikasi and 60 Non Sertifikasi pelatihan.
		 *
		 * ## OPTIONS
		 *
		 * [--force]
		 * : Delete existing seeded posts and recreate them.
		 *
		 * @param array $args       Positional arguments.
		 * @param array $assoc_args Associative arguments.
		 * @return void
		 */
		public function seed( array $args, array $assoc_args ): void {
			$force = ! empty( $assoc_args['force'] );

			$sertifikasi     = $this->count_seeded( 'Sertifikasi' );
			$non_sertifikasi = $this->count_seeded( 'Non Sertifikasi' );

			if ( ! $force && $sertifikasi >= 60 && $non_sertifikasi >= 60 ) {
				WP_CLI::success( 'Data seed sudah lengkap (60 + 60). Gunakan --force untuk membuat ulang.' );
				return;
			}

			if ( $force || $sertifikasi > 0 || $non_sertifikasi > 0 ) {
				$deleted = $this->delete_seeded();
				WP_CLI::log( sprintf( 'Menghapus %d pelatihan seed lama.', $deleted ) );
			}

			$terms = $this->ensure_terms();
			$total = 0;

			foreach ( array( 'Sertifikasi', 'Non Sertifikasi' ) as $jenis ) {
				for ( $i = 0; $i < 60; $i++ ) {
					$post_id = $this->create_pelatihan( $jenis, $i, $total, $terms );

					if ( $post_id > 0 ) {
						++$total;
					}
				}
			}

			WP_CLI::success( sprintf( 'Seed selesai: %d pelatihan (60 Sertifikasi, 60 Non Sertifikasi).', $total ) );
		}

		/**
		 * Build the taxonomy term map, creating any missing terms.
		 *
		 * @return array<string, array<string, WP_Term>>
		 */
		private function ensure_terms(): array {
			$groups = array(
				FC_TAX_JENIS    => array( 'Sertifikasi', 'Non Sertifikasi' ),
				FC_TAX_KATEGORI => array( 'K3 & Safety', 'Manajemen Risiko', 'Lingkungan Kerja', 'Kesehatan Kerja', 'Teknik Industri' ),
				FC_TAX_METODE   => array( 'Online', 'Tatap Muka' ),
				FC_TAX_LOKASI   => array( 'Yogyakarta', 'Jakarta', 'Surabaya' ),
			);

			$map = array();

			foreach ( $groups as $taxonomy => $names ) {
				foreach ( $names as $name ) {
					$term = get_term_by( 'name', $name, $taxonomy );

					if ( ! $term ) {
						$inserted = wp_insert_term( $name, $taxonomy );

						if ( ! is_wp_error( $inserted ) ) {
							$term = get_term( (int) $inserted['term_id'], $taxonomy );
						}
					}

					if ( $term instanceof WP_Term ) {
						$map[ $taxonomy ][ $name ] = $term;
					}
				}
			}

			return $map;
		}

		/**
		 * Create one pelatihan post with thumbnail, terms, and detail meta.
		 *
		 * @param string                                $jenis     Jenis term name.
		 * @param int                                   $index     Index within the jenis loop.
		 * @param int                                   $global_index Global index for asset rotation.
		 * @param array<string, array<string, WP_Term>> $terms Term map from ensure_terms().
		 * @return int New post ID, or 0 on failure.
		 */
		private function create_pelatihan( string $jenis, int $index, int $global_index, array $terms ): int {
			$titles = array(
				'Ahli K3 Umum',
				'Petugas K3 Kimia',
				'Ahli K3 Konstruksi',
				'Auditor SMK3',
				'Ahli K3 Listrik',
				'Teknisi K3 Kebakaran',
				'Ahli K3 Lingkungan',
				'Petugas K3 Ruang Terbatas',
				'Ahli K3 Ergonomi',
				'Ahli K3 Industri',
				'Petugas K3 Bahan Kimia',
				'Ahli K3 Pesawat Angkat',
				'Ahli K3 Bangunan Gedung',
				'Auditor ISO 45001',
				'Petugas P3K',
				'Ahli K3 Kebakaran',
				'Petugas K3 Listrik',
				'Ahli K3 Mekanik',
				'Ahli K3 Pengelasan',
				'Petugas K3 Ketinggian',
			);
			$levels = array( '', ' - Lanjutan', ' - Profesional' );
			$title  = $titles[ $index % 20 ] . $levels[ intdiv( $index, 20 ) ];
			$suffix = 'Non Sertifikasi' === $jenis ? ' (Non Sertifikasi)' : '';

			$kategori_names = array( 'K3 & Safety', 'Manajemen Risiko', 'Lingkungan Kerja', 'Kesehatan Kerja', 'Teknik Industri' );
			$metode_names   = array( 'Online', 'Tatap Muka' );
			$lokasi_names   = array( 'Yogyakarta', 'Jakarta', 'Surabaya' );
			$tempat_names   = array( 'Hotel Grand Mercure', 'Hotel Santika Premiere', 'Hotel Bumi Surabaya' );

			$kategori = $kategori_names[ $global_index % 5 ];
			$metode   = $metode_names[ $global_index % 2 ];
			$lokasi   = $lokasi_names[ $global_index % 3 ];
			$tanggal  = $this->date_label( $global_index );
			$tanggal2 = $this->date_label( $global_index + 14 );

			$post_id = wp_insert_post(
				array(
					'post_type'    => FC_CPT_PELATIHAN,
					'post_status'  => 'publish',
					'post_title'   => $title . $suffix,
					'post_name'    => sanitize_title( $title . $suffix ),
					'post_excerpt' => sprintf( 'Program %s untuk meningkatkan kompetensi dan kepatuhan keselamatan kerja.', $title ),
					'post_content' => sprintf(
						'<p>Pelatihan %1$s dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja yang selamat. Materi disusun mengikuti kebutuhan industri dan regulasi yang berlaku.</p><p>Peserta akan mempelajari identifikasi bahaya, penilaian risiko, pengendalian, serta praktik dokumentasi melalui studi kasus dan simulasi.</p>',
						esc_html( $title )
					),
				),
				true
			);

			if ( is_wp_error( $post_id ) ) {
				WP_CLI::warning( sprintf( 'Gagal membuat "%s": %s', $title, $post_id->get_error_message() ) );
				return 0;
			}

			$post_id = (int) $post_id;

			if ( isset( $terms[ FC_TAX_JENIS ][ $jenis ] ) ) {
				wp_set_object_terms( $post_id, array( (int) $terms[ FC_TAX_JENIS ][ $jenis ]->term_id ), FC_TAX_JENIS );
			}

			if ( isset( $terms[ FC_TAX_KATEGORI ][ $kategori ] ) ) {
				wp_set_object_terms( $post_id, array( (int) $terms[ FC_TAX_KATEGORI ][ $kategori ]->term_id ), FC_TAX_KATEGORI );
			}

			if ( isset( $terms[ FC_TAX_METODE ][ $metode ] ) ) {
				wp_set_object_terms( $post_id, array( (int) $terms[ FC_TAX_METODE ][ $metode ]->term_id ), FC_TAX_METODE );
			}

			if ( isset( $terms[ FC_TAX_LOKASI ][ $lokasi ] ) ) {
				wp_set_object_terms( $post_id, array( (int) $terms[ FC_TAX_LOKASI ][ $lokasi ]->term_id ), FC_TAX_LOKASI );
			}

			$attachment_id = $this->image_attachment( 'thumb-' . ( ( $global_index % 6 ) + 1 ) . '.jpg' );

			if ( $attachment_id > 0 ) {
				set_post_thumbnail( $post_id, $attachment_id );
			}

			update_post_meta( $post_id, '_fc_tanggal', $tanggal );
			update_post_meta( $post_id, '_fc_termasuk', 'Termasuk Sertifikat & Modul' );
			update_post_meta(
				$post_id,
				'_fc_modul',
				"Pengenalan K3\nDasar hukum keselamatan kerja\nIdentifikasi bahaya\n\nManajemen Risiko\nMatriks risiko\nPengendalian risiko\n\nPraktik Lapangan\nSimulasi inspeksi\nStudi kasus industri"
			);
			update_post_meta(
				$post_id,
				'_fc_persyaratan',
				"Minimal pendidikan SMA/SMK\nFotokopi KTP\nSurat keterangan sehat\nPas foto ukuran 3x4"
			);
			update_post_meta(
				$post_id,
				'_fc_fasilitas',
				"Sertifikat resmi\nModul pelatihan\nMakan siang dan coffee break\nTransportasi lokal"
			);
			update_post_meta(
				$post_id,
				'_fc_metode_pelatihan',
				"Presentasi interaktif\nDiskusi kelompok\nSimulasi dan praktik"
			);
			update_post_meta(
				$post_id,
				'_fc_jadwal',
				sprintf( "%s | %s | %s\n%s | %s | %s", $tanggal, $tempat_names[ $global_index % 3 ], $lokasi, $tanggal2, $tempat_names[ $global_index % 3 ], $lokasi )
			);
			update_post_meta( $post_id, '_fc_seeded', '1' );

			return $post_id;
		}

		/**
		 * Format a demo date in Indonesian.
		 *
		 * @param int $offset Week offset.
		 * @return string
		 */
		private function date_label( int $offset ): string {
			$months = array(
				1 => 'Januari',
				'Februari',
				'Maret',
				'April',
				'Mei',
				'Juni',
				'Juli',
				'Agustus',
				'September',
				'Oktober',
				'November',
				'Desember',
			);
			$time   = strtotime( sprintf( '+%d weeks', $offset % 26 ), strtotime( '2027-01-04' ) );

			return sprintf( '%d %s %d', (int) gmdate( 'j', $time ), $months[ (int) gmdate( 'n', $time ) ], (int) gmdate( 'Y', $time ) );
		}

		/**
		 * Return a reusable seed attachment for an image file.
		 *
		 * @param string $filename Image basename under assets/images.
		 * @return int Attachment ID, or 0 on failure.
		 */
		private function image_attachment( string $filename ): int {
			$existing = get_posts(
				array(
					'post_type'      => 'attachment',
					'post_status'    => 'inherit',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'meta_key'       => '_fc_seed_image', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Demo seeder lookup.
					'meta_value'     => $filename, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Demo seeder lookup.
				)
			);

			if ( ! empty( $existing ) ) {
				$file = get_attached_file( (int) $existing[0] );

				if ( $file && file_exists( $file ) ) {
					return (int) $existing[0];
				}
			}

			$source = get_template_directory() . '/assets/images/' . $filename;

			if ( ! file_exists( $source ) ) {
				WP_CLI::warning( sprintf( 'Aset tidak ditemukan: %s', $filename ) );
				return 0;
			}

			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';

			global $wp_filesystem;

			if ( ! $wp_filesystem ) {
				WP_Filesystem();
			}

			$contents = $wp_filesystem->get_contents( $source );

			if ( false === $contents ) {
				return 0;
			}

			$upload = wp_upload_bits( $filename, null, $contents );

			if ( ! empty( $upload['error'] ) ) {
				WP_CLI::warning( sprintf( 'Gagal mengunggah %s: %s', $filename, $upload['error'] ) );
				return 0;
			}

			$filetype = wp_check_filetype( $upload['file'] );
			$post_id  = wp_insert_attachment(
				array(
					'post_mime_type' => $filetype['type'],
					'post_title'     => sanitize_file_name( $filename ),
					'post_content'   => '',
					'post_status'    => 'inherit',
				),
				$upload['file'],
				null,
				true
			);

			if ( is_wp_error( $post_id ) ) {
				return 0;
			}

			wp_update_attachment_metadata( (int) $post_id, wp_generate_attachment_metadata( (int) $post_id, $upload['file'] ) );
			update_post_meta( (int) $post_id, '_fc_seed_image', $filename );

			return (int) $post_id;
		}

		/**
		 * Count seeded posts for one jenis term.
		 *
		 * @param string $jenis Jenis term name.
		 * @return int
		 */
		private function count_seeded( string $jenis ): int {
			$term = get_term_by( 'name', $jenis, FC_TAX_JENIS );

			if ( ! $term ) {
				return 0;
			}

			$query = new WP_Query(
				array(
					'post_type'      => FC_CPT_PELATIHAN,
					'post_status'    => 'any',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'meta_key'       => '_fc_seeded', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Demo seeder lookup.
					'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Demo seeder lookup.
					'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query -- Filter by jenis term.
						array(
							'taxonomy' => FC_TAX_JENIS,
							'field'    => 'term_id',
							'terms'    => (int) $term->term_id,
						),
					),
				)
			);

			return (int) $query->post_count;
		}

		/**
		 * Delete every post marked as seeded.
		 *
		 * @return int Number of deleted posts.
		 */
		private function delete_seeded(): int {
			$ids = get_posts(
				array(
					'post_type'      => FC_CPT_PELATIHAN,
					'post_status'    => 'any',
					'posts_per_page' => -1,
					'fields'         => 'ids',
					'meta_key'       => '_fc_seeded', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- Demo seeder lookup.
					'meta_value'     => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- Demo seeder lookup.
				)
			);

			$deleted = 0;

			foreach ( $ids as $id ) {
				if ( wp_delete_post( (int) $id, true ) ) {
					++$deleted;
				}
			}

			return $deleted;
		}
	}

	WP_CLI::add_command( 'fresh seed', array( 'FC_Seed_Command', 'seed' ) );
}
