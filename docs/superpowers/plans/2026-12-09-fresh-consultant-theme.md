# Fresh Consultant Theme Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membangun tema WordPress classic `fresh-consultant` yang responsif dan pixel-dekat dengan tiga screenshot desain, lengkap dengan CPT, filter, pagination, detail, form pendaftaran, seeder demo, dan README.

**Architecture:** Tema classic mandiri di `wp-content/themes/fresh-consultant`, tanpa plugin dan tanpa build tool. Satu CPT `pelatihan` + taxonomy untuk filter; meta sederhana untuk konten detail; template PHP + CSS/JS vanilla. GitHub ditunda sampai instruksi terpisah.

**Tech Stack:** WordPress 7.2, PHP 8.5, CSS custom properties, JavaScript vanilla, WP-CLI, Poppins self-host, headless Chrome, phpcs WordPress.

**Spec:** `images/Design1.1.png` (Home), `images/Design1.2.png` (Detail Pelatihan), `images/Design1.3.png` (Pendaftaran), plus keputusan wawancara 2026-12-09.

## Global Constraints

- Jangan mengubah tema `ipsum`.
- Tema baru: `wp-content/themes/fresh-consultant`, classic theme, text domain `fresh-consultant`.
- PHP mengikuti WordPress Coding Standards, indentasi tab, prefix fungsi `fc_`, meta prefix `_fc_`.
- Tanpa plugin baru, tanpa Composer/npm/build.
- Tidak ada `git init`, commit, atau GitHub sampai instruksi terpisah.
- Semua string UI berbahasa Indonesia dan memakai fungsi i18n.
- Token warna: `#000D27` navy, `#1D4EA3` primary, `#123573` primary-dark, `#19C357` green, `#E8EEF8` surface, `#F8FAFC` surface-2, `#E4E9F0` border, `#111B2C` text, `#64748B` muted, `#92959D` faint.
- Container 1200px; radius kartu 16px; radius pill 999px; font Poppins 400/500/600/700.
- Filter berlaku ke section Sertifikasi dan Non Sertifikasi sekaligus; pagination tiap section independen.
- Form harus berfungsi tanpa JavaScript (POST biasa) dan diperhalus dengan AJAX.
- Semua output di-escape; semua input disanitasi; nonce + honeypot wajib.
- Komentar CSS menjelaskan alasan, bukan mengulang properti.
- Commit per task ditunda; setiap task berakhir dengan checkpoint verifikasi.

## Review Focus

1. **Pagination dua section:** memilih halaman 2 Sertifikasi tidak boleh mereset halaman Non Sertifikasi, dan filter harus tetap terbawa. Test ada di Task 8.
2. **Form tanpa JavaScript:** wizard harus tetap mengirim semua field step 1–3 dan server menerima hasil valid. Test ada di Task 13.
3. **Input berbahaya/kosong:** nonce salah, honeypot terisi, email tidak valid, field kosong harus ditolak tanpa membuat baris `pendaftaran`. Test ada di Task 12.
4. **Meta detail kosong/rusak:** pelatihan tanpa meta atau format jadwal rusak tidak boleh memunculkan PHP warning; section kosong dilewati. Test ada di Task 10 dan Task 11.
5. **Mobile 390px:** nav, filter, tabs, dan tabel tidak menyebabkan overflow horizontal; semua tetap dapat digunakan. Test ada di Task 17.

---

### Task 1: Tema Skeleton, Token, dan Dokumen Domain

**Files:**
- Create: `GLOSSARY.md`
- Create: `docs/adr/0001-classic-theme.md`
- Create: `docs/adr/0002-single-cpt-taxonomy.md`
- Create: `docs/adr/0003-simple-meta-storage.md`
- Create: `wp-content/themes/fresh-consultant/style.css`
- Create: `wp-content/themes/fresh-consultant/functions.php`
- Create: `wp-content/themes/fresh-consultant/inc/setup.php`
- Create: `wp-content/themes/fresh-consultant/index.php`

**Interfaces:**
- Produces: `FC_THEME_VERSION = '1.0.0'`; `fc_setup(): void`; `fc_enqueue_assets(): void`; CSS variables `--fc-navy`, `--fc-primary`, `--fc-primary-dark`, `--fc-green`, `--fc-surface`, `--fc-surface-2`, `--fc-border`, `--fc-text`, `--fc-muted`, `--fc-faint`, `--fc-radius-card`, `--fc-radius-pill`, `--fc-shadow-card`, `--fc-container`.

- [x] **Step 1: Tulis `GLOSSARY.md`** berisi istilah: Pelatihan, Jenis Pelatihan, Kategori, Metode, Lokasi, Pendaftaran, Modul, Jadwal. Satu definisi per istilah, tanpa detail implementasi.
- [x] **Step 2: Tulis tiga ADR** dengan format Status/Konteks/Keputusan/Konsekuensi: classic theme, satu CPT + taxonomy jenis, meta sederhana + editor.
- [x] **Step 3: Tulis `style.css`** dengan header `Theme Name: Fresh Consultant`, `Text Domain: fresh-consultant`, `Version: 1.0.0`, lalu blok `:root` berisi semua token di Global Constraints.
- [x] **Step 4: Implementasikan `functions.php` dan `inc/setup.php`**: definisikan `FC_THEME_VERSION`, `require_once` setup, `add_action('after_setup_theme','fc_setup')`, `add_action('wp_enqueue_scripts','fc_enqueue_assets')`; `fc_setup()` mendaftarkan `title-tag`, `post-thumbnails`, `html5`, menu `primary` dan `footer`; enqueue `style.css` dan `assets/js/main.js` dengan `defer`.
- [x] **Step 5: Tulis `index.php`** minimal yang memanggil `get_header()`, loop judul, `get_footer()`.
- [x] **Step 6: Verifikasi tema terdaftar**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html theme list
```
Expected: baris `fresh-consultant` muncul, status `inactive`.

- [x] **Step 7: Verifikasi standar**

Run:
```bash
phpcs --standard=WordPress wp-content/themes/fresh-consultant
```
Expected: tidak ada error; warning yang tidak material dicatat.

- [x] **Step 8: Checkpoint.** Commit ditunda sesuai Q10.

---

### Task 2: Aset Font, Foto, Logo, dan Badge

**Files:**
- Create: `wp-content/themes/fresh-consultant/assets/fonts/poppins/poppins-400.woff2`
- Create: `wp-content/themes/fresh-consultant/assets/fonts/poppins/poppins-500.woff2`
- Create: `wp-content/themes/fresh-consultant/assets/fonts/poppins/poppins-600.woff2`
- Create: `wp-content/themes/fresh-consultant/assets/fonts/poppins/poppins-700.woff2`
- Create: `wp-content/themes/fresh-consultant/assets/images/hero-home.jpg`
- Create: `wp-content/themes/fresh-consultant/assets/images/worker-detail.jpg`
- Create: `wp-content/themes/fresh-consultant/assets/images/worker-registration.jpg`
- Create: `wp-content/themes/fresh-consultant/assets/images/thumb-1.jpg` sampai `thumb-6.jpg`
- Create: `wp-content/themes/fresh-consultant/assets/images/logo.svg`
- Create: `wp-content/themes/fresh-consultant/assets/images/badge-alpk3.svg`
- Create: `wp-content/themes/fresh-consultant/assets/images/badge-hse.svg`
- Create: `wp-content/themes/fresh-consultant/assets/images/badge-iso.svg`
- Modify: `wp-content/themes/fresh-consultant/style.css`
- Modify: `wp-content/themes/fresh-consultant/inc/setup.php`

**Interfaces:**
- Produces: file aset dengan nama di atas; `@font-face` family `Poppins` bobot 400–700; helper `fc_asset(string $path): string` mengembalikan `get_template_directory_uri() . '/assets/' . ltrim($path, '/')`.

- [x] **Step 1: Unduh Poppins** bobot 400/500/600/700 dalam format `woff2` dari Google Fonts, simpan dengan nama persis di atas.
- [x] **Step 2: Unduh 9 foto stok gratis** bertema konstruksi/pelatihan kerja (1 hero, 2 worker, 6 thumbnail kartu) dari Unsplash/Pexels. Catat URL sumber untuk README.
- [x] **Step 3: Kompres foto** menjadi lebar maksimal 1600px (hero) dan 480px (thumbnail), kualitas wajar. Jangan ubah nama file.
- [x] **Step 4: Buat `logo.svg`, tiga badge SVG** sebagai mock teks/ikon yang menyerupai desain, bukan gambar merek resmi.
- [x] **Step 5: Tambahkan `@font-face`** di awal `style.css` untuk empat file, `font-display: swap`, `font-family: Poppins`.
- [x] **Step 6: Tambahkan `fc_asset()`** ke `inc/setup.php`.
- [x] **Step 7: Verifikasi aset**

Run:
```bash
file wp-content/themes/fresh-consultant/assets/fonts/poppins/*.woff2
file wp-content/themes/fresh-consultant/assets/images/*
```
Expected: semua `woff2` terdeteksi Web Open Font Format; semua gambar terdeteksi JPEG/PNG/SVG valid.

- [x] **Step 8: Checkpoint.** Commit ditunda.

---

### Task 3: CPT, Taxonomy, dan Term Default

**Files:**
- Create: `wp-content/themes/fresh-consultant/inc/cpt.php`
- Create: `wp-content/themes/fresh-consultant/inc/taxonomies.php`
- Modify: `wp-content/themes/fresh-consultant/functions.php`
- Modify: `wp-content/themes/fresh-consultant/inc/setup.php`

**Interfaces:**
- Produces: konstanta `FC_CPT_PELATIHAN='pelatihan'`, `FC_CPT_PENDAFTARAN='pendaftaran'`, `FC_TAX_JENIS='jenis_pelatihan'`, `FC_TAX_KATEGORI='kategori_pelatihan'`, `FC_TAX_METODE='metode'`, `FC_TAX_LOKASI='lokasi'`; `fc_register_post_types(): void`; `fc_register_taxonomies(): void`; `fc_default_terms(): array{taxonomy:string, terms:string[]}`; `fc_maybe_create_default_terms(): void`.

- [x] **Step 1: Implementasikan `inc/cpt.php`**: `pelatihan` public dengan `has_archive => false`, `rewrite => ['slug'=>'pelatihan']`, supports title/editor/thumbnail/excerpt/custom-fields; `pendaftaran` `public => false`, `show_ui => true`, `supports => ['title','custom-fields']`, capability `edit_posts`.
- [x] **Step 2: Implementasikan `inc/taxonomies.php`**: empat taxonomy non-hierarchical untuk `pelatihan`; `jenis_pelatihan` dengan term default `Sertifikasi` dan `Non Sertifikasi`; `kategori_pelatihan` default `K3 & Safety`; `metode` default `Online`, `Tatap Muka`; `lokasi` default `Yogyakarta`.
- [x] **Step 3: Daftarkan hook** di `functions.php`: `init` untuk kedua register; term default dibuat sekali pada aktivasi lewat `fc_maybe_create_default_terms()` yang dipanggil dari `after_switch_theme`.
- [x] **Step 4: Verifikasi pendaftaran**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html post-type list --fields=name,public
docker exec wordpress-local wp --allow-root --path=/var/www/html taxonomy list --fields=name,object_type
```
Expected: `pelatihan` public, `pendaftaran` non-public, empat taxonomy terhubung ke `pelatihan`.

- [x] **Step 5: Verifikasi CRUD**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html post create --post_type=pelatihan --post_title="Tes Pelatihan" --post_status=publish --porcelain
docker exec wordpress-local wp --allow-root --path=/var/www/html post list --post_type=pelatihan --format=count
```
Expected: ID tercetak, jumlah minimal 1. Hapus post tes setelah verifikasi.

- [x] **Step 6: Checkpoint.** Commit ditunda.

---

### Task 4: Meta Box, Parser, dan Template Tags

**Files:**
- Create: `wp-content/themes/fresh-consultant/inc/meta.php`
- Create: `wp-content/themes/fresh-consultant/inc/template-tags.php`
- Modify: `wp-content/themes/fresh-consultant/functions.php`

**Interfaces:**
- Consumes: konstanta CPT/taxonomy dari Task 3.
- Produces: meta key `_fc_tanggal`, `_fc_termasuk`, `_fc_modul`, `_fc_persyaratan`, `_fc_fasilitas`, `_fc_metode_pelatihan`, `_fc_jadwal`, `_fc_seeded`; `fc_parse_modul(string $raw): array<int, array{judul:string, items:string[]}>`; `fc_parse_lines(string $raw): string[]`; `fc_parse_jadwal(string $raw): array<int, array{tanggal:string, tempat:string, kota:string}>`; `fc_get_meta(int $post_id, string $key, string $default=''): string`.

- [x] **Step 1: Implementasikan meta box** "Detail Pelatihan" dengan field: Tanggal, Termasuk, Modul (textarea), Persyaratan (textarea), Fasilitas (textarea), Metode Pelatihan (textarea), Jadwal (textarea).
- [x] **Step 2: Simpan meta** lewat `save_post_pelatihan` dengan nonce `fc_meta_nonce`, cek capability, sanitasi `sanitize_text_field` untuk teks dan `sanitize_textarea_field` untuk blok.
- [x] **Step 3: Implementasikan parser**:
  - `fc_parse_modul`: grup dipisah baris kosong; baris pertama grup = judul; sisanya item.
  - `fc_parse_lines`: `preg_split('/\R/', $raw)` lalu `array_filter` trim.
  - `fc_parse_jadwal`: tiap baris dipecah `|`, butuh minimal 3 kolom; baris tidak valid dilewati tanpa warning.
- [x] **Step 4: Verifikasi parser**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html eval 'var_export(fc_parse_modul("Kelompok Dasar\nItem A (1 JP)\nItem B (2 JP)\n\nKelompok Penunjang\nItem C"));'
docker exec wordpress-local wp --allow-root --path=/var/www/html eval 'var_export(fc_parse_jadwal("12 - 16 Agustus 2026|-\nrusak\n2 Sep 2026|Kantor|Yogyakarta"));'
```
Expected: modul menghasilkan 2 grup dengan item tepat; jadwal hanya 2 baris valid, baris `rusak` dilewati.

- [x] **Step 5: Checkpoint.** Commit ditunda.

---

### Task 5: Query Builder Filter dan Dua Section

**Files:**
- Create: `wp-content/themes/fresh-consultant/inc/query.php`
- Modify: `wp-content/themes/fresh-consultant/functions.php`

**Interfaces:**
- Consumes: `FC_CPT_PELATIHAN`, taxonomy dari Task 3.
- Produces: `fc_get_filter_params(): array{s:string,kategori:string,metode:string,jenis:string,lokasi:string,urutkan:string}`; `fc_jenis_slug(bool $sertifikasi): string`; `fc_build_pelatihan_query(string $jenis_slug, int $paged, array $params): WP_Query`.

- [x] **Step 1: Implementasikan `fc_get_filter_params()`** dari `$_GET` dengan `sanitize_text_field`/`sanitize_title`, whitelist `urutkan` pada `['terbaru','terlama','judul']`, default `terbaru`.
- [x] **Step 2: Implementasikan `fc_build_pelatihan_query()`**: `post_type=pelatihan`, `post_status=publish`, `posts_per_page=12`, `paged`, `tax_query` untuk jenis/kategori/metode/lokasi yang tidak kosong, `s` untuk pencarian, `orderby` sesuai `urutkan`.
- [x] **Step 3: Verifikasi filter**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html eval '$_GET=["metode"=>"online","urutkan"=>"judul","s"=>"K3"]; $p=fc_get_filter_params(); var_export($p); $q=fc_build_pelatihan_query("sertifikasi",1,$p); echo " found=".$q->found_posts;'
```
Expected: parameter tersanitasi; query mengembalikan angka `found_posts` tanpa error.

- [x] **Step 4: Verifikasi fallback** dengan `$_GET=["urutkan"=>"drop table"]`; expected `urutkan` menjadi `terbaru`.
- [x] **Step 5: Checkpoint.** Commit ditunda.

---

### Task 6: Header, Footer, Navigasi, dan Search Overlay

**Files:**
- Create: `wp-content/themes/fresh-consultant/header.php`
- Create: `wp-content/themes/fresh-consultant/footer.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/header/nav.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/header/search-overlay.php`
- Create: `wp-content/themes/fresh-consultant/assets/js/main.js`
- Modify: `wp-content/themes/fresh-consultant/style.css`

**Interfaces:**
- Consumes: `fc_asset()` dari Task 2; menu `primary`/`footer` dari Task 1.
- Produces: markup header dengan class `fc-header`, `fc-header--transparent` pada Home; footer dengan class `fc-footer`; search overlay `fc-search-overlay`; JS global `window.FC = { init(): void }`.

- [x] **Step 1: Tulis `header.php`** memuat `wp_head()`, `body_class()`, skip link, logo SVG/teks, `get_template_part('template-parts/header/nav')`, tombol search, tombol "Hubungi Kami" ke halaman Kontak.
- [x] **Step 2: Tulis `template-parts/header/nav.php`** dengan `wp_nav_menu` fallback daftar Beranda, Tentang Kami, Pelatihan (dropdown kategori), Artikel, Aktivitas, Kontak; tombol hamburger `aria-expanded="false"`.
- [x] **Step 3: Tulis `template-parts/header/search-overlay.php`** berisi form `action=home_url('/')`, input `name=s`, tombol submit, tombol tutup.
- [x] **Step 4: Tulis `footer.php`** sesuai desain: logo, alamat, badge, kolom Navigasi, kolom Butuh bantuan (telepon/email), copyright, ikon sosial inline SVG.
- [x] **Step 5: Implementasikan JS dasar** di `main.js`: toggle overlay search, toggle menu mobile, escape menutup, focus trap sederhana; hormati `prefers-reduced-motion`.
- [x] **Step 6: Verifikasi render**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html theme activate fresh-consultant
curl -s http://localhost:8080/ | grep -o "Beranda\|Tentang Kami\|Hubungi Kami\|PT FRESH GALANG MANDIRI" | sort -u
```
Expected: tema aktif; keempat teks ditemukan tanpa PHP warning.

- [x] **Step 7: Checkpoint.** Commit ditunda.

---

### Task 7: Home Hero, Search, Filter Bar, dan Kartu

**Files:**
- Create: `wp-content/themes/fresh-consultant/front-page.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/home/hero.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/home/filter-bar.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/card/pelatihan.php`
- Modify: `wp-content/themes/fresh-consultant/inc/template-tags.php`
- Modify: `wp-content/themes/fresh-consultant/style.css`

**Interfaces:**
- Consumes: `fc_get_filter_params()` dari Task 5; `fc_asset()` dari Task 2.
- Produces: `fc_card_meta(int $post_id): array{tanggal:string,kategori:string,lokasi:string,metode:string}`; `fc_render_pelatihan_card(int $post_id, bool $echo=true): string`; partial hero/filter/card; form filter dengan field `s`, `kategori`, `metode`, `jenis`, `lokasi`, `urutkan`.

- [x] **Step 1: Implementasikan `fc_card_meta()`** mengambil tanggal meta, term kategori pertama, term lokasi pertama, term metode pertama.
- [x] **Step 2: Implementasikan `fc_render_pelatihan_card()`** dengan markup: thumbnail, badge metode, judul, meta `kategori | lokasi`, ikon kalender + tanggal. Escape semua output.
- [x] **Step 3: Tulis hero** dengan gambar `hero-home.jpg`, overlay, eyebrow "Program Pelatihan", heading desain, search input + tombol "Cari Pelatihan".
- [x] **Step 4: Tulis filter bar** berisi lima dropdown dengan chevron: Kategori, Metode, Sertifikasi, Lokasi, Urutkan; nilai terpilih dipertahankan dari `fc_get_filter_params()`.
- [x] **Step 5: Tulis `front-page.php`** merangkai hero, filter bar, dan placeholder section (grid diisi Task 8).
- [x] **Step 6: Verifikasi markup**

Run:
```bash
curl -s http://localhost:8080/ | grep -o "Cari pelatihan atau kompetensi\|Cari Pelatihan\|Kategori\|Metode\|Sertifikasi\|Lokasi\|Urutkan" | sort -u
```
Expected: semua teks muncul.

- [x] **Step 7: Verifikasi kartu** dengan satu post uji ber-thumbnail dan term; curl harus memuat `fc-card` dan judul post.
- [x] **Step 8: Checkpoint.** Commit ditunda.

---

### Task 8: Grid Dua Section dan Pagination Independen

**Files:**
- Create: `wp-content/themes/fresh-consultant/template-parts/home/grid-section.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/home/pagination.php`
- Modify: `wp-content/themes/fresh-consultant/front-page.php`
- Modify: `wp-content/themes/fresh-consultant/inc/query.php`
- Modify: `wp-content/themes/fresh-consultant/inc/template-tags.php`
- Modify: `wp-content/themes/fresh-consultant/style.css`

**Interfaces:**
- Consumes: `fc_build_pelatihan_query()`, `fc_render_pelatihan_card()`.
- Produces: `fc_pagination(int $total_pages, int $current, string $param, array $extra_args=[]): string`; section Home dengan judul "Sertifikasi" (`sert_paged`) dan "Non Sertifikasi" (`non_paged`).

- [x] **Step 1: Implementasikan `fc_pagination()`** memakai `paginate_links` base pada Home, `add_args` berisi filter aktif + parameter section lain, panah prev/next, halaman aktif biru.
- [x] **Step 2: Implementasikan `grid-section.php`** menerima `$args = ['judul','jenis','paged','param','background']`, menjalankan query, render grid 3 kolom, pagination, dan pesan "Tidak ada pelatihan".
- [x] **Step 3: Ubah `front-page.php`** merender dua section; `sert_paged` dan `non_paged` dibaca terpisah dengan `max(1, absint($_GET[...]))`.
- [x] **Step 4: Verifikasi pagination independen**

Run:
```bash
curl -s "http://localhost:8080/?sert_paged=2&non_paged=3&metode=online&urutkan=judul" | grep -o 'non_paged=3\|sert_paged=2\|metode=online\|urutkan=judul' | sort -u
```
Expected: keempat parameter muncul di tautan pagination; tidak ada yang hilang.

- [x] **Step 5: Verifikasi section** dengan 12+ post uji; expected section Sertifikasi menampilkan maksimal 12 kartu dan tautan halaman 1–5 bila jumlah cukup.
- [x] **Step 6: Review Focus 1.** Pastikan memilih halaman Sertifikasi tidak mengubah `non_paged`; covered oleh Step 4.
- [x] **Step 7: Checkpoint.** Commit ditunda.

---

### Task 9: AJAX Filter

**Files:**
- Create: `wp-content/themes/fresh-consultant/inc/ajax.php`
- Modify: `wp-content/themes/fresh-consultant/functions.php`
- Modify: `wp-content/themes/fresh-consultant/assets/js/main.js`
- Modify: `wp-content/themes/fresh-consultant/template-parts/home/filter-bar.php`

**Interfaces:**
- Consumes: `fc_get_filter_params()`, `fc_build_pelatihan_query()`, `fc_pagination()`.
- Produces: action `wp_ajax_fc_filter` / `wp_ajax_nopriv_fc_filter`; nonce `fc_filter`; respons JSON `{success:bool, html_sert:string, html_non:string, pag_sert:string, pag_non:string, count_sert:int, count_non:int}`; `fc_ajax_filter(): void`.

- [x] **Step 1: Implementasikan `fc_ajax_filter()`** dengan `check_ajax_referer('fc_filter','nonce')`, baca `$_POST` lewat `fc_get_filter_params()`, render dua section memakai output buffering, kirim `wp_send_json_success`.
- [x] **Step 2: Daftarkan action** di `functions.php` untuk user login dan anonim.
- [x] **Step 3: Tambahkan nonce** ke filter form lewat `wp_nonce_field('fc_filter','nonce',false)`.
- [x] **Step 4: Implementasikan JS** di `main.js`: submit filter dicegat `fetch`, update `#fc-section-sert` dan `#fc-section-non`, update URL dengan `history.pushState`, tampilkan status loading, fallback ke submit normal bila fetch gagal.
- [x] **Step 5: Verifikasi endpoint valid**

Run:
```bash
NONCE=$(docker exec wordpress-local wp --allow-root --path=/var/www/html eval 'echo wp_create_nonce("fc_filter");')
curl -s -X POST http://localhost:8080/wp-admin/admin-ajax.php -d "action=fc_filter&nonce=$NONCE&metode=online&urutkan=judul" | head -c 200
```
Expected: JSON `"success":true` dengan `html_sert`/`html_non`.

- [x] **Step 6: Verifikasi nonce salah**

Run:
```bash
curl -s -o /dev/null -w "%{http_code}" -X POST http://localhost:8080/wp-admin/admin-ajax.php -d "action=fc_filter&nonce=salah"
```
Expected: `403`.

- [x] **Step 7: Checkpoint.** Commit ditunda.

---

### Task 10: Detail Pelatihan — Shell, Info Bar, Tabs, Sidebar

**Files:**
- Create: `wp-content/themes/fresh-consultant/single-pelatihan.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/single/info-bar.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/single/tabs.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/single/sidebar-form.php`
- Modify: `wp-content/themes/fresh-consultant/style.css`

**Interfaces:**
- Consumes: `fc_get_meta()`, `fc_card_meta()`.
- Produces: markup `fc-detail-hero`, `fc-detail-info`, `fc-detail-tabs`, `fc-detail-body`, `fc-sidebar-form`; anchor `#overview`, `#kurikulum`, `#persyaratan`, `#fasilitas`, `#training-method`, `#jadwal`.

- [x] **Step 1: Tulis `single-pelatihan.php`** dengan hero: judul, pill "Termasuk Sertifikat…", tombol "Daftar Pelatihan Sekarang" ke halaman Pendaftaran dengan `?pelatihan_id=<id>`, gambar `worker-detail.jpg`.
- [x] **Step 2: Implementasikan info bar** tiga item: tanggal meta, nama term metode, nama term lokasi; sembunyikan item kosong sekaligus seluruh bar bila semua kosong.
- [x] **Step 3: Implementasikan tabs** enam anchor sesuai desain; tab pertama aktif.
- [x] **Step 4: Implementasikan sidebar form** field Nama Lengkap, Nama Perusahaan, Email, No HP, Judul Pelatihan (prefill judul post), Pesan, tombol submit; form action ke `admin-post.php` action `fc_pendaftaran`, nonce `fc_pendaftaran`, honeypot `fc_website`.
- [x] **Step 5: Verifikasi markup**

Run:
```bash
curl -s "http://localhost:8080/?pelatihan=ID" -o /tmp/fc-detail.html
grep -o "Tentang Pelatihan\|Overview\|Kurikulum\|Persyaratan\|Fasilitas\|Training Method\|Jadwal\|Daftar Pelatihan Sekarang" /tmp/fc-detail.html | sort -u
```
Expected: semua label muncul; tidak ada `PHP Warning`.

- [x] **Step 6: Review Focus 4.** Buat post tanpa meta, curl detail, expected markup tanpa warning dan info bar tidak dirender.
- [x] **Step 7: Checkpoint.** Commit ditunda.

---

### Task 11: Detail Pelatihan — Accordion, List, Jadwal, Related

**Files:**
- Create: `wp-content/themes/fresh-consultant/template-parts/single/accordion-modul.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/single/list-card.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/single/jadwal-table.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/single/related.php`
- Modify: `wp-content/themes/fresh-consultant/single-pelatihan.php`
- Modify: `wp-content/themes/fresh-consultant/assets/js/main.js`
- Modify: `wp-content/themes/fresh-consultant/style.css`

**Interfaces:**
- Consumes: `fc_parse_modul()`, `fc_parse_lines()`, `fc_parse_jadwal()`, `fc_render_pelatihan_card()`.
- Produces: accordion dengan `aria-expanded`; list-card generik `$args=['judul','items','id']`; tabel jadwal header navy; related maksimal 3.

- [x] **Step 1: Implementasikan accordion modul** dari `fc_parse_modul`; grup pertama terbuka; tombol `aria-expanded`; JS toggle. Bila modul kosong, section tidak dirender.
- [x] **Step 2: Implementasikan `list-card.php`** untuk Persyaratan, Fasilitas, Training Method memakai `fc_parse_lines`; item dengan ikon centang.
- [x] **Step 3: Implementasikan `jadwal-table.php`** memakai `fc_parse_jadwal`; kolom Tanggal, Tempat, Kota; bila kosong tampilkan baris "Belum ada jadwal".
- [x] **Step 4: Implementasikan `related.php`**: query 3 pelatihan kategori sama, exclude ID saat ini, fallback 3 terbaru; render kartu.
- [x] **Step 5: Implementasikan anchor tabs aktif** via `IntersectionObserver` di `main.js`.
- [x] **Step 6: Verifikasi parser tampil**

Run:
```bash
grep -o "Kelompok Dasar\|Kelompok Penunjang\|Persyaratan Peserta\|Training Method\|Jadwal Pelatihan Tersedia\|Pelatihan yang Mungkin Anda Butuhkan" /tmp/fc-detail.html | sort -u
```
Expected: semua judul section muncul untuk post dengan meta lengkap.

- [x] **Step 7: Review Focus 4.** Set meta `_fc_jadwal` ke `"rusak"` dan `_fc_modul` kosong; curl detail; expected tanpa warning, jadwal menampilkan pesan kosong, accordion tidak dirender.
- [x] **Step 8: Verifikasi related** maksimal 3 kartu, tidak memuat post saat ini.
- [x] **Step 9: Checkpoint.** Commit ditunda.

---

### Task 12: Backend Form Pendaftaran — Validasi, Simpan, Email, Admin

**Files:**
- Create: `wp-content/themes/fresh-consultant/inc/forms.php`
- Modify: `wp-content/themes/fresh-consultant/inc/cpt.php`
- Modify: `wp-content/themes/fresh-consultant/inc/ajax.php`
- Modify: `wp-content/themes/fresh-consultant/functions.php`

**Interfaces:**
- Consumes: `FC_CPT_PENDAFTARAN`, meta key pendaftaran.
- Produces: meta `_fc_nama`, `_fc_perusahaan`, `_fc_email`, `_fc_hp`, `_fc_judul_pelatihan`, `_fc_jumlah_peserta`, `_fc_pesan`, `_fc_sumber`, `_fc_email_sent`; `fc_validate_pendaftaran(array $data): array<string,string>`; `fc_save_pendaftaran(array $data, string $sumber): int`; `fc_handle_pendaftaran(array $data, string $sumber): array{success:bool, errors:array<string,string>, id:int}`; `fc_handle_registration_request(): void`; `fc_set_notice(string $type, string $message): void`; `fc_get_notice(): ?array{type:string,message:string}`; `fc_ajax_pendaftaran(): void`.

- [x] **Step 1: Implementasikan validasi** field wajib `nama`, `perusahaan`, `email`, `hp`, `judul_pelatihan`; `email` harus `is_email`; `jumlah_peserta` bila diisi harus `absint` > 0; `pesan` bebas; honeypot `fc_website` harus kosong.
- [x] **Step 2: Implementasikan penyimpanan** `wp_insert_post` status `private`, title `nama — perusahaan`, simpan semua meta, tandai `_fc_sumber` = `detail` atau `pendaftaran`.
- [x] **Step 3: Implementasikan handler POST** `fc_handle_registration_request()` pada `admin_post_fc_pendaftaran` dan `admin_post_nopriv_fc_pendaftaran`: cek nonce `fc_pendaftaran`, panggil handler, set notice via transient 60 detik dengan key cookie acak, redirect ke `wp_get_referer()`.
- [x] **Step 4: Implementasikan email best-effort** ke `get_option('admin_email')`, subjek berisi judul pelatihan, isi ringkasan; simpan `_fc_email_sent` boolean; jangan gagalkan submit bila email gagal.
- [x] **Step 5: Implementasikan AJAX** `fc_ajax_pendaftaran()` dengan nonce, kembalikan JSON `{success,errors,message,id}`; daftarkan action `wp_ajax_fc_pendaftaran` dan `wp_ajax_nopriv_fc_pendaftaran`.
- [x] **Step 6: Admin UX** kolom list `pendaftaran`: Perusahaan, Email, HP, Pelatihan, Sumber, Tanggal; meta box read-only berisi semua data.
- [x] **Step 7: Verifikasi valid**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html eval '$d=["nama"=>"Budi","perusahaan"=>"PT Uji","email"=>"budi@example.com","hp"=>"08123","judul_pelatihan"=>"Ahli K3","jumlah_peserta"=>10,"pesan"=>"Tes","fc_website"=>""]; $r=fc_handle_pendaftaran($d,"pendaftaran"); var_export($r);'
docker exec wordpress-local wp --allow-root --path=/var/www/html post list --post_type=pendaftaran --format=count
```
Expected: `success=true`, `id` > 0, jumlah bertambah 1.

- [x] **Step 8: Review Focus 3.** Uji tiga kasus: email `bukan-email`, honeypot terisi, nonce tidak ada. Expected: `success=false`, error field terkait, jumlah `pendaftaran` tidak bertambah.
- [x] **Step 9: Checkpoint.** Commit ditunda.

---

### Task 13: Wizard Pendaftaran dan Submit Sidebar

**Files:**
- Create: `wp-content/themes/fresh-consultant/page-pendaftaran.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/form/registration-wizard.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/form/field.php`
- Create: `wp-content/themes/fresh-consultant/template-parts/form/notice.php`
- Modify: `wp-content/themes/fresh-consultant/assets/js/main.js`
- Modify: `wp-content/themes/fresh-consultant/style.css`

**Interfaces:**
- Consumes: `fc_handle_pendaftaran()`, `fc_get_notice()`, `fc_asset()`, nonce `fc_pendaftaran`.
- Produces: wizard 3 langkah dengan field step 1 `judul_pelatihan`, `jumlah_peserta`, `perusahaan`; step 2 `nama`, `email`, `hp`, `pesan`; step 3 ringkasan; tombol `Selanjutnya`/`Sebelumnya`/`Kirim Pendaftaran`; panel sukses `fc-form-success`; toast `fc-toast`.

- [x] **Step 1: Tulis `page-pendaftaran.php`** dengan panel kiri navy (judul, subjudul, gambar `worker-registration.jpg`, dekorasi), panel kanan berisi wizard.
- [x] **Step 2: Implementasikan wizard** dengan `<form method="post" action="admin-post.php" data-fc-wizard>`; hidden `action=fc_pendaftaran`, nonce, honeypot; semua field step 1–3 ada di DOM; tanpa JS semua tampil bertumpuk dan satu tombol submit.
- [x] **Step 3: Implementasikan `field.php`** untuk input, textarea, select, pesan error `aria-describedby`.
- [x] **Step 4: Implementasikan `notice.php`** menampilkan sukses/gagal dari `fc_get_notice()` dengan `aria-live="polite"`.
- [x] **Step 5: Implementasikan JS wizard**: tampilkan satu step, validasi HTML5 + pesan inline, tombol prev/next, ringkasan step 3, submit via `fetch` ke AJAX; bila `success` tampilkan panel sukses + toast; bila gagal tampilkan error dan toast gagal.
- [x] **Step 6: Prefill** `judul_pelatihan` dari `$_GET['pelatihan_id']` (ID) atau `judul_pelatihan` (teks).
- [x] **Step 7: Verifikasi markup dan no-JS**

Run:
```bash
curl -s http://localhost:8080/pendaftaran/ | grep -o 'data-fc-step="[123]"\|name="judul_pelatihan"\|name="nama"\|name="email"\|Kirim Pendaftaran' | sort -u
```
Expected: step 1–3, semua field, tombol kirim muncul.

- [x] **Step 8: Review Focus 2.** Pastikan form tanpa JS mengirim semua field; handler Task 12 menerima dan menyimpan; expected sukses.
- [x] **Step 9: Verifikasi sukses AJAX** lewat browser headless atau `wp eval` handler; expected panel sukses dan baris `pendaftaran` bertambah.
- [x] **Step 10: Checkpoint.** Commit ditunda.

---

### Task 14: Halaman Statis, Artikel, Search, dan 404

**Files:**
- Create: `wp-content/themes/fresh-consultant/page.php`
- Create: `wp-content/themes/fresh-consultant/home.php`
- Create: `wp-content/themes/fresh-consultant/archive.php`
- Create: `wp-content/themes/fresh-consultant/search.php`
- Create: `wp-content/themes/fresh-consultant/404.php`
- Modify: `wp-content/themes/fresh-consultant/style.css`

**Interfaces:**
- Consumes: `get_header()`, `get_footer()`, `fc_render_pelatihan_card()`.
- Produces: template halaman statis dengan judul + konten; arsip Artikel dengan ringkasan + pagination; search menampilkan pelatihan dan post; 404 dengan tautan Beranda.

- [x] **Step 1: Implementasikan `page.php`** memakai header/footer, judul, `the_content()`.
- [x] **Step 2: Implementasikan `home.php` dan `archive.php`** daftar post dengan thumbnail, judul, tanggal, excerpt, pagination.
- [x] **Step 3: Implementasikan `search.php`** memisahkan hasil `pelatihan` memakai kartu dan post biasa memakai daftar; tampilkan jumlah hasil.
- [x] **Step 4: Implementasikan `404.php`** pesan dan tombol ke Beranda.
- [x] **Step 5: Verifikasi**

Run:
```bash
for u in "/artikel/" "/?s=K3" "/tidak-ada-halaman/"; do echo -n "$u "; curl -s -o /dev/null -w "%{http_code}\n" "http://localhost:8080$u"; done
```
Expected: `/artikel/` 200, search 200, halaman acak 404.

- [x] **Step 6: Checkpoint.** Commit ditunda.

---

### Task 15: Bootstrap Situs Saat Aktivasi

**Files:**
- Create: `wp-content/themes/fresh-consultant/inc/bootstrap.php`
- Modify: `wp-content/themes/fresh-consultant/inc/setup.php`
- Modify: `wp-content/themes/fresh-consultant/functions.php`

**Interfaces:**
- Consumes: taxonomy dari Task 3.
- Produces: `fc_bootstrap_site_content(): void` pada `after_switch_theme`; membuat halaman `Home`, `Pendaftaran`, `Tentang Kami`, `Artikel`, `Aktivitas`, `Kontak`; set `show_on_front=page`, `page_on_front`=Home, `page_for_posts`=Artikel; membuat menu `Primary` dan menetapkan lokasi `primary`; idempoten (tidak menduplikasi).

- [x] **Step 1: Implementasikan `fc_bootstrap_site_content()`**: cek halaman berdasarkan slug, buat jika belum ada dengan konten placeholder rapi; set `_wp_page_template` halaman Pendaftaran ke `page-pendaftaran.php`.
- [x] **Step 2: Buat menu** "Primary" berisi Beranda, Tentang Kami, Pelatihan (custom link ke Home), Artikel, Aktivitas, Kontak; tetapkan ke lokasi `primary`.
- [x] **Step 3: Panggil dari hook** `after_switch_theme`.
- [x] **Step 4: Verifikasi**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html theme activate fresh-consultant
docker exec wordpress-local wp --allow-root --path=/var/www/html page list --fields=post_title,post_name
docker exec wordpress-local wp --allow-root --path=/var/www/html option get page_on_front
docker exec wordpress-local wp --allow-root --path=/var/www/html menu location list
```
Expected: enam halaman ada; `page_on_front` menunjuk Home; lokasi `primary` terisi.

- [x] **Step 5: Verifikasi idempoten** dengan aktivasi ulang; expected jumlah halaman tidak bertambah.
- [x] **Step 6: Checkpoint.** Commit ditunda.

---

### Task 16: Seeder Demo 60 + 60

**Files:**
- Create: `wp-content/themes/fresh-consultant/inc/seed.php`
- Modify: `wp-content/themes/fresh-consultant/functions.php`

**Interfaces:**
- Consumes: CPT/taxonomy/meta dari Task 3–4; aset dari Task 2.
- Produces: WP-CLI command `wp fresh seed [--force]`; class `FC_Seed_Command` method `seed(array $args, array $assoc_args): void`; 60 `pelatihan` term `Sertifikasi` + 60 term `Non Sertifikasi`; setiap post punya thumbnail, kategori, metode, lokasi, tanggal, dan meta detail; post ditandai `_fc_seeded=1`.

- [x] **Step 1: Implementasikan command** dengan `WP_CLI::add_command('fresh seed', 'FC_Seed_Command')`; hanya daftar bila `class WP_CLI` ada.
- [x] **Step 2: Implementasikan generator** siklus 6 thumbnail, 5 kategori, 2 metode, 3 lokasi, tanggal bervariasi, judul bervariasi; set featured image dari file aset lewat `media_sideload_image`/`wp_insert_attachment` (idempoten dengan cek meta).
- [x] **Step 3: Implementasikan `--force`**: hapus hanya post dengan `_fc_seeded=1` sebelum membuat ulang.
- [x] **Step 4: Implementasikan idempotensi**: bila sudah ada 60 per jenis, lewati dengan pesan `WP_CLI::success`.
- [x] **Step 5: Verifikasi jumlah**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html fresh seed
docker exec wordpress-local wp --allow-root --path=/var/www/html post list --post_type=pelatihan --format=count
docker exec wordpress-local wp --allow-root --path=/var/www/html term list jenis_pelatihan --fields=name,count
```
Expected: total 120; `Sertifikasi` 60, `Non Sertifikasi` 60.

- [x] **Step 6: Verifikasi idempoten dan force**

Run:
```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html fresh seed
docker exec wordpress-local wp --allow-root --path=/var/www/html fresh seed --force
```
Expected: run kedua tidak menambah; `--force` tetap 120.

- [x] **Step 7: Verifikasi Home** memuat pagination 5 halaman per section.
- [x] **Step 8: Checkpoint.** Commit ditunda.

---

### Task 17: Responsif, Animasi, Aksesibilitas, dan Pixel Polish

**Files:**
- Modify: `wp-content/themes/fresh-consultant/style.css`
- Modify: `wp-content/themes/fresh-consultant/assets/js/main.js`
- Modify: template yang perlu class responsif

**Interfaces:**
- Consumes: semua markup dari task sebelumnya.
- Produces: breakpoint 1024/768/560; grid 3→2→1; sidebar turun; hamburger; filter scroll horizontal; tabel scroll; wizard stack; animasi reveal, hover, transisi; dukungan `prefers-reduced-motion`; focus-visible; skip link.

- [x] **Step 1: Terapkan layout responsif** untuk header, hero, filter, grid, pagination, detail, sidebar, tabel, footer, wizard.
- [x] **Step 2: Terapkan animasi** memakai `IntersectionObserver` kelas `is-visible`; transisi hover kartu/tombol; transisi step wizard; toast.
- [x] **Step 3: Tambahkan guard** `@media (prefers-reduced-motion: reduce)` mematikan animasi/transisi.
- [x] **Step 4: Audit aksesibilitas** fokus terlihat, `aria-expanded`, `aria-live`, label field, alt gambar, kontras teks, tabel `caption`.
- [x] **Step 5: Verifikasi screenshot**

Run:
```bash
google-chrome --headless --disable-gpu --screenshot=/tmp/home-1440.png --window-size=1440,2000 http://localhost:8080/
google-chrome --headless --disable-gpu --screenshot=/tmp/home-390.png --window-size=390,2000 http://localhost:8080/
google-chrome --headless --disable-gpu --screenshot=/tmp/detail-1440.png --window-size=1440,2000 "http://localhost:8080/?p=ID"
google-chrome --headless --disable-gpu --screenshot=/tmp/daftar-1440.png --window-size=1440,1200 http://localhost:8080/pendaftaran/
```
Expected: tangkapan layar dibuat; bandingkan visual dengan `images/Design1.1–1.3.png`.

- [x] **Step 6: Review Focus 5.** Cek 390px: tidak ada overflow horizontal; nav, filter, tabs, tabel dapat dipakai.
- [x] **Step 7: Checkpoint.** Commit ditunda.

---

### Task 18: README dan Verifikasi Akhir

**Files:**
- Create: `README.md`
- Create: `wp-content/themes/fresh-consultant/readme.txt`

**Interfaces:**
- Consumes: seluruh implementasi.
- Produces: README berisi install, menjalankan, struktur, fitur, kredit aset, dan bagian penggunaan AI.

- [x] **Step 1: Tulis README** dengan: prasyarat, `docker compose -f docker-compose.local.yml up -d --build`, aktivasi tema, `wp fresh seed`, URL `localhost:8080`, akun admin, struktur folder, fitur, kredit foto/font, dan bagian "Penggunaan AI" yang menjelaskan bagian dibantu AI serta bagian yang diperiksa/diperbaiki manual.
- [x] **Step 2: Tulis `readme.txt` tema** singkat: nama, versi, lisensi, changelog, kredit font/gambar.
- [x] **Step 3: Jalankan verifikasi menyeluruh**

Run:
```bash
phpcs --standard=WordPress wp-content/themes/fresh-consultant
docker exec wordpress-local wp --allow-root --path=/var/www/html post list --post_type=pelatihan --format=count
for u in "/" "/artikel/" "/pendaftaran/" "/?s=K3" "/tidak-ada/"; do echo -n "$u "; curl -s -o /dev/null -w "%{http_code}\n" "http://localhost:8080$u"; done
docker logs wordpress-local 2>&1 | tail -50
```
Expected: phpcs tanpa error material; count 120; status 200/200/200/200/404; log tanpa `PHP Fatal`/`Warning` dari tema.

- [x] **Step 4: Uji ulang filter/pagination/form** memakai URL dan handler dari Task 8, 9, 12.
- [x] **Step 5: Bandingkan screenshot akhir** dengan tiga gambar desain; catat deviasi yang tersisa dan alasan.
- [x] **Step 6: Checkpoint.** Laporkan ringkasan, bukti, risiko. Jangan git init.

---

## Catatan Eksekusi Git (ditunda)

Saat instruksi pengiriman GitHub diberikan, jalankan `git init`, buat `.gitignore` yang mempertahankan tema + README + docs, lalu commit per task dengan pesan Conventional Commits, contoh:

```text
feat(theme): scaffold fresh-consultant with design tokens
feat(data): add pelatihan CPT and taxonomies
feat(home): add hero, filters, two-section grids and pagination
feat(detail): add detail template, accordion, schedule and related
feat(form): add validated registration flow and admin entries
feat(seed): add WP-CLI demo seeder for 120 pelatihan
docs: add install and AI usage README
```

Belum ada tindakan Git sampai perintah terpisah.

---

## Self-Review

- **Spec coverage:** 3 desain → Task 6–11, 13, 17; filter/pagination → Task 5, 8, 9; form → Task 12, 13; seeder → Task 16; nav → Task 14, 15; README → Task 18; aset → Task 2; token → Task 1.
- **Step scan:** setiap step punya perintah/expected output; tidak ada "TBD" atau "handle edge cases" tanpa nilai.
- **Type consistency:** nama fungsi, meta key, action, nonce, dan query param konsisten antar task.
- **Review Focus:** lima risiko dipetakan ke Task 8, 12, 13, 10–11, 17.
- **Proportion:** plan memuat kontrak dan verifikasi, bukan isi penuh kode.
