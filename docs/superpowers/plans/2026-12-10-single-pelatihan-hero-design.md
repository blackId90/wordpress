# Single Pelatihan Hero Design 1.2 Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Menyelaraskan hero dan info bar halaman single pelatihan dengan `images/Design1.2.png`: hero split terang dengan foto kanan, info bar berupa band bergaris.

**Architecture:** Ubah markup hero full-bleed di `single-pelatihan.php` menjadi grid dua kolom di dalam `.fc-container`. Ganti CSS `.fc-detail-hero*` dan `.fc-detail-info*`; hero home tidak disentuh. Naikkan versi aset agar browser memuat CSS baru.

**Tech Stack:** WordPress classic theme PHP, CSS, Poppins, Docker/WP-CLI, PHPCS.

**Spec:** `images/Design1.2.png`; `AGENTS.md`; hasil diagnosis dan rencana pada percakapan ini.

## Global Constraints

- Hanya ubah `wp-content/themes/fresh-consultant/`.
- Jangan ubah `template-parts/home/hero.php`, `style.css` hero home, atau `template-parts/home/filter-bar.php`.
- Gunakan token yang ada: `--fc-navy`, `--fc-primary`, `--fc-surface`, `--fc-surface-2`, `--fc-border`, `--fc-radius-card`, `--fc-radius-pill`, `--fc-container`.
- Pertahankan breakpoint `1024px` dan `640px`.
- PHP memakai tab, WordPress coding standards, dan escaping yang ada.
- Tidak ada dependency, library, atau aset gambar baru.
- URL verifikasi: `http://localhost:8080/pelatihan/petugas-k3-ketinggian/`.
- Perintah WP-CLI: `docker exec wordpress-local wp --allow-root --path=/var/www/html <command>`.
- Jangan commit kecuali diminta saat eksekusi.

## Review Focus

1. Judul pelatihan panjang di viewport 320px: harus wrap, tidak menyebabkan horizontal scroll.
2. `_fc_termasuk` kosong: pill tetap tampil dengan teks fallback `Termasuk Sertifikat`.
3. Gambar `worker-detail.jpg` gagal dimuat: area media tetap punya ruang karena `aspect-ratio`.
4. Breakpoint 1024px/640px: hero turun menjadi satu kolom tanpa overflow.
5. Info bar di mobile: item menumpuk, separator vertikal hilang, border atas per item muncul.

---

## File Structure

- Modify: `wp-content/themes/fresh-consultant/single-pelatihan.php` — markup hero.
- Modify: `wp-content/themes/fresh-consultant/style.css` — hero detail, info bar, responsive.
- Modify: `wp-content/themes/fresh-consultant/functions.php` — versi aset.
- Modify: `wp-content/themes/fresh-consultant/style.css` header — versi tema.

Tidak ada file baru.

---

### Task 1: Ubah markup hero menjadi split layout

**Files:**
- Modify: `wp-content/themes/fresh-consultant/single-pelatihan.php:17-38`
- Verify: `wp-content/themes/fresh-consultant/single-pelatihan.php`

**Interfaces:**
- Consumes: `$fc_post_id`, `$fc_termasuk`, `fc_asset()`, `add_query_arg()`, `home_url()`, `the_title()`.
- Produces class: `.fc-detail-hero`, `.fc-detail-hero__inner`, `.fc-detail-hero__content`, `.fc-detail-hero__title`, `.fc-detail-hero__pill`, `.fc-detail-hero__actions`, `.fc-detail-hero__media`, `.fc-detail-hero__image`.
- Menghapus: `.fc-detail-hero__shade`, `.fc-detail-hero__eyebrow`.

- [x] **Step 1: Tulis pemeriksaan gagal**

Jalankan:

```bash
curl -sL 'http://localhost:8080/pelatihan/petugas-k3-ketinggian/' | grep -q 'fc-detail-hero__shade' && echo 'FAIL: shade masih ada'
curl -sL 'http://localhost:8080/pelatihan/petugas-k3-ketinggian/' | grep -q 'fc-detail-hero__media' || echo 'FAIL: media belum ada'
```

Expected: dua baris `FAIL` muncul.

- [x] **Step 2: Ganti blok `<section class="fc-detail-hero">`**

Struktur baru:

```php
<section class="fc-detail-hero">
	<div class="fc-container fc-detail-hero__inner">
		<div class="fc-detail-hero__content">
			<h1 class="fc-detail-hero__title"><?php the_title(); ?></h1>
			<span class="fc-detail-hero__pill">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
					<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"></circle>
					<path d="m8.5 12 2.3 2.3 4.7-4.6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"></path>
				</svg>
				<?php
				if ( '' !== $fc_termasuk ) {
					echo esc_html( $fc_termasuk );
				} else {
					esc_html_e( 'Termasuk Sertifikat', 'fresh-consultant' );
				}
				?>
			</span>
			<div class="fc-detail-hero__actions">
				<a class="fc-btn fc-btn--primary" href="<?php echo esc_url( add_query_arg( 'pelatihan_id', $fc_post_id, home_url( '/pendaftaran/' ) ) ); ?>">
					<?php esc_html_e( 'Daftar Pelatihan Sekarang', 'fresh-consultant' ); ?>
				</a>
			</div>
		</div>
		<div class="fc-detail-hero__media">
			<img class="fc-detail-hero__image" src="<?php echo esc_url( fc_asset( 'images/worker-detail.jpg' ) ); ?>" alt="" loading="eager">
		</div>
	</div>
</section>
```

Hapus `<p class="fc-detail-hero__eyebrow">`, `<div class="fc-detail-hero__shade">`, dan `<img>` lama yang berada langsung di dalam section.

- [x] **Step 3: Jalankan pemeriksaan lulus**

```bash
curl -sL 'http://localhost:8080/pelatihan/petugas-k3-ketinggian/' | grep -q 'fc-detail-hero__media' && echo 'PASS: media ada'
curl -sL 'http://localhost:8080/pelatihan/petugas-k3-ketinggian/' | grep -q 'fc-detail-hero__shade' || echo 'PASS: shade hilang'
curl -sL 'http://localhost:8080/pelatihan/petugas-k3-ketinggian/' | grep -q 'fc-detail-hero__eyebrow' || echo 'PASS: eyebrow hilang'
php -l wp-content/themes/fresh-consultant/single-pelatihan.php
```

Expected: tiga `PASS`, lalu `No syntax errors detected`.

- [x] **Step 4: Commit** — dilewati: repo bukan git working tree dan user belum minta commit.

```bash
git add wp-content/themes/fresh-consultant/single-pelatihan.php
git commit -m "feat: split single pelatihan hero markup"
```

---

### Task 2: Ganti CSS hero detail menjadi split terang

**Files:**
- Modify: `wp-content/themes/fresh-consultant/style.css:864-926`
- Modify: `wp-content/themes/fresh-consultant/style.css:1250-1258`
- Modify: `wp-content/themes/fresh-consultant/style.css:1274-1278`
- Verify: `wp-content/themes/fresh-consultant/style.css`

**Interfaces:**
- Consumes class dari Task 1.
- Produces aturan CSS final untuk `.fc-detail-hero`, `.fc-detail-hero__inner`, `.fc-detail-hero__content`, `.fc-detail-hero__title`, `.fc-detail-hero__pill`, `.fc-detail-hero__actions`, `.fc-detail-hero__media`, `.fc-detail-hero__image`.
- Menghapus aturan `.fc-detail-hero__shade` dan `.fc-detail-hero__eyebrow`.

- [x] **Step 1: Tulis pemeriksaan gagal**

```bash
rtk grep -A4 '^\.fc-detail-hero {' wp-content/themes/fresh-consultant/style.css | grep -q 'min-height: 440px' && echo 'FAIL: hero masih full-bleed'
rtk grep -q 'fc-detail-hero__shade' wp-content/themes/fresh-consultant/style.css && echo 'FAIL: aturan shade masih ada'
```

Expected: dua `FAIL`.

- [x] **Step 2: Ganti blok CSS hero desktop**

Ganti `.fc-detail-hero` sampai `.fc-detail-hero__actions` dengan:

```css
.fc-detail-hero {
	padding: 56px 0 64px;
	background: var(--fc-surface-2);
}

.fc-detail-hero__inner {
	display: grid;
	grid-template-columns: minmax(0, 1fr) minmax(0, 0.92fr);
	align-items: center;
	gap: 48px;
}

.fc-detail-hero__content {
	color: var(--fc-text);
}

.fc-detail-hero__title {
	max-width: 640px;
	margin: 0 0 20px;
	color: var(--fc-navy);
	font-size: clamp(30px, 3.6vw, 42px);
	line-height: 1.16;
	font-weight: 600;
}

.fc-detail-hero__pill {
	display: inline-flex;
	align-items: center;
	gap: 8px;
	padding: 8px 16px;
	border: 0;
	border-radius: var(--fc-radius-pill);
	background: var(--fc-surface);
	color: var(--fc-primary);
	font-size: 13px;
	font-weight: 500;
}

.fc-detail-hero__pill svg {
	flex: 0 0 auto;
}

.fc-detail-hero__actions {
	margin-top: 24px;
}

.fc-detail-hero__media {
	overflow: hidden;
	border-radius: var(--fc-radius-card);
	background: var(--fc-surface);
	aspect-ratio: 3 / 2;
}

.fc-detail-hero__image {
	display: block;
	width: 100%;
	height: 100%;
	object-fit: cover;
}
```

Hapus aturan `.fc-detail-hero__shade` dan `.fc-detail-hero__eyebrow`.

- [x] **Step 3: Ganti aturan responsive hero**

Di `@media (max-width: 1024px)`, ganti aturan `.fc-detail-hero` dan `.fc-detail-hero__content` dengan:

```css
.fc-detail-hero__inner {
	grid-template-columns: 1fr;
	gap: 32px;
}
```

Di `@media (max-width: 640px)`, ganti aturan `.fc-detail-hero__content` dengan:

```css
.fc-detail-hero {
	padding: 32px 0 40px;
}

.fc-detail-hero__title {
	font-size: clamp(26px, 7vw, 32px);
}
```

- [x] **Step 4: Verifikasi struktur CSS**

```bash
rtk grep -A4 '^\.fc-detail-hero {' wp-content/themes/fresh-consultant/style.css
rtk grep 'fc-detail-hero__shade\|fc-detail-hero__eyebrow' wp-content/themes/fresh-consultant/style.css || echo 'PASS: selector lama hilang'
rtk grep -A5 '^\.fc-detail-hero__media {' wp-content/themes/fresh-consultant/style.css
```

Expected: grid hero, tidak ada selector lama, dan `aspect-ratio: 3 / 2`.

- [x] **Step 5: Cek visual desktop dan mobile** — verifikasi visual diserahkan ke user (tidak ada browser otomatis).

Buka `http://localhost:8080/pelatihan/petugas-k3-ketinggian/`.

Desktop: background hero terang, judul navy di kiri, foto pekerja rounded di kanan, pill biru muda dengan ikon check, tombol biru di bawah pill.
Mobile 375px: hero satu kolom, judul wrap, tidak ada horizontal scroll.

- [x] **Step 6: Commit** — dilewati: repo bukan git working tree dan user belum minta commit.

```bash
git add wp-content/themes/fresh-consultant/style.css
git commit -m "style: align single pelatihan hero with design"
```

---

### Task 3: Ubah info bar menjadi band bergaris

**Files:**
- Modify: `wp-content/themes/fresh-consultant/style.css:928-956`
- Modify: `wp-content/themes/fresh-consultant/style.css:1280-1295`
- Verify: `wp-content/themes/fresh-consultant/style.css`

**Interfaces:**
- Consumes markup dari `wp-content/themes/fresh-consultant/template-parts/single/info-bar.php` tanpa perubahan.
- Produces aturan CSS untuk `.fc-detail-info` dan `.fc-detail-info__list`.

- [x] **Step 1: Tulis pemeriksaan gagal**

```bash
rtk grep -A3 '^\.fc-detail-info {' wp-content/themes/fresh-consultant/style.css | grep -q 'margin-top: -38px' && echo 'FAIL: info bar masih kartu melayang'
rtk grep -A10 '^\.fc-detail-info__list {' wp-content/themes/fresh-consultant/style.css | grep -q 'box-shadow' && echo 'FAIL: shadow kartu masih ada'
```

Expected: dua `FAIL`.

- [x] **Step 2: Ganti CSS info bar desktop**

Ganti `.fc-detail-info` dan `.fc-detail-info__list` dengan:

```css
.fc-detail-info {
	position: relative;
	z-index: 10;
	margin-top: 0;
	background: #fff;
	border-top: 1px solid var(--fc-border);
	border-bottom: 1px solid var(--fc-border);
}

.fc-detail-info__list {
	display: flex;
	flex-wrap: wrap;
	gap: 12px 40px;
	margin: 0;
	padding: 22px 0;
	background: transparent;
	border-radius: 0;
	box-shadow: none;
	list-style: none;
}
```

Pertahankan aturan `.fc-detail-info__item`, separator, ikon, label, dan value.

- [x] **Step 3: Ganti aturan mobile info bar**

Di `@media (max-width: 640px)`:

- Hapus `.fc-detail-info { margin-top: -24px; }`.
- Ubah `.fc-detail-info__list` menjadi:

```css
.fc-detail-info__list {
	flex-direction: column;
	gap: 14px;
	padding: 18px 0;
}
```

Pertahankan aturan border-top per item yang sudah ada.

- [x] **Step 4: Verifikasi**

```bash
rtk grep -A6 '^\.fc-detail-info {' wp-content/themes/fresh-consultant/style.css
rtk grep 'margin-top: -38px\|margin-top: -24px' wp-content/themes/fresh-consultant/style.css || echo 'PASS: negative margin hilang'
```

Expected: `border-top` dan `border-bottom` ada; tidak ada negative margin.

- [x] **Step 5: Cek visual** — verifikasi visual diserahkan ke user.

Desktop: info bar tepat di bawah hero, latar putih, garis atas/bawah, tanpa shadow dan tanpa sudut kartu.
Mobile: tiga item menumpuk, garis pemisah horizontal.

- [x] **Step 6: Commit** — dilewati: repo bukan git working tree dan user belum minta commit.

```bash
git add wp-content/themes/fresh-consultant/style.css
git commit -m "style: turn detail info bar into bordered band"
```

---

### Task 4: Naikkan versi aset dan verifikasi penuh

**Files:**
- Modify: `wp-content/themes/fresh-consultant/functions.php:12`
- Modify: `wp-content/themes/fresh-consultant/style.css:7`
- Verify: halaman single pelatihan, CSS terkirim, PHPCS.

**Interfaces:**
- Consumes semua perubahan Task 1-3.
- Produces `FC_THEME_VERSION` bernilai `1.0.1` dan `Version: 1.0.1` di header tema.

- [x] **Step 1: Tulis pemeriksaan gagal**

```bash
rtk grep -q "FC_THEME_VERSION', '1.0.0'" wp-content/themes/fresh-consultant/functions.php && echo 'FAIL: versi aset masih 1.0.0'
```

Expected: `FAIL`.

- [x] **Step 2: Ubah versi**

Ubah `functions.php`:

```php
define( 'FC_THEME_VERSION', '1.0.1' );
```

Ubah header `style.css`:

```css
Version: 1.0.1
```

- [x] **Step 3: Verifikasi versi CSS terkirim**

```bash
curl -sL 'http://localhost:8080/pelatihan/petugas-k3-ketinggian/' | grep -o 'style.css?ver=[0-9.]*' | head -1
```

Expected: `style.css?ver=1.0.1`.

- [x] **Step 4: Verifikasi markup dan PHP**

```bash
curl -sL 'http://localhost:8080/pelatihan/petugas-k3-ketinggian/' > /tmp/single-pelatihan.html
grep -q 'fc-detail-hero__media' /tmp/single-pelatihan.html && echo 'PASS: media'
grep -q 'fc-detail-hero__shade' /tmp/single-pelatihan.html || echo 'PASS: shade hilang'
grep -q 'fc-detail-hero__eyebrow' /tmp/single-pelatihan.html || echo 'PASS: eyebrow hilang'
php -l wp-content/themes/fresh-consultant/single-pelatihan.php
php -l wp-content/themes/fresh-consultant/functions.php
```

Expected: semua `PASS`, lalu dua `No syntax errors detected`.

- [x] **Step 5: Jalankan PHPCS**

```bash
phpcs --standard=WordPress wp-content/themes/fresh-consultant/single-pelatihan.php wp-content/themes/fresh-consultant/functions.php
```

Expected: tidak ada error baru pada file yang diubah.

- [x] **Step 6: Jalankan checklist visual akhir** — verifikasi visual diserahkan ke user (tidak ada browser otomatis).

Buka `http://localhost:8080/pelatihan/petugas-k3-ketinggian/` dan periksa:

- Desktop 1440px: hero terang, dua kolom, foto kanan rounded, pill biru muda bercheck, CTA biru.
- Info bar: band bergaris, bukan kartu melayang.
- 1024px: hero satu kolom, gambar penuh lebar.
- 375px: tidak ada horizontal scroll; judul panjang wrap; pill dan CTA tetap terbaca.
- Fokus keyboard pada CTA terlihat.

- [x] **Step 7: Commit** — dilewati: repo bukan git working tree dan user belum minta commit.

```bash
git add wp-content/themes/fresh-consultant/style.css wp-content/themes/fresh-consultant/functions.php
git commit -m "chore: bump theme asset version"
```

---

## Self-Review

- **Spec coverage:** Hero split, teks navy, foto kanan rounded, pill biru muda bercheck, CTA biru, info bar band, responsive, cache-bust — semuanya punya task.
- **Step scan:** Setiap step punya perintah atau hasil yang bisa dicek. Step CSS memuat nilai final, bukan instruksi samar.
- **Type consistency:** Class baru konsisten antara Task 1 dan Task 2. Task 3 tidak mengubah markup info bar.
- **Review Focus:** Lima risiko sudah dipetakan ke verifikasi Task 2 dan Task 4.
- **Proportion:** Rencana memuat keputusan desain yang tidak bisa ditebak implementer; tidak menulis ulang seluruh stylesheet.
