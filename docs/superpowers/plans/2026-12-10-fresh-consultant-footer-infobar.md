# Fresh Consultant Footer + Info Bar Alignment Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Selaraskan footer dan info bar halaman `single-pelatihan` theme `fresh-consultant` dengan referensi `images/Design1.2.png`.

**Architecture:** Ubah markup `footer.php` + `template-parts/single/info-bar.php`, lalu tulis ulang blok CSS terkait di `style.css`. Tambah dua aset SVG badge ISO putih. Tidak ada build step; verifikasi lewat `php -l`, `phpcs`, grep kontrak DOM, dan screenshot Chrome headless.

**Tech Stack:** PHP 8.5, WordPress classic theme, CSS murni, inline SVG, Google Chrome headless, Python PIL untuk crop/inspeksi screenshot.

**Spec:** `images/Design1.2.png` (single-pelatihan), `images/Design1.3.png` (detail footer). Keputusan sesi: cakupan footer+info bar, `--fc-container` tetap 1200, logo tetap teks, badge Tersertifikasi = ISO 9001:2015 + ISO 45001:2018.

## Global Constraints

- Theme aktif: `fresh-consultant`. Jangan ubah `header.php`.
- Hanya sentuh: `footer.php`, `template-parts/single/info-bar.php`, `style.css`, `functions.php:12`, dua aset SVG baru.
- `--fc-container` tetap `1200px`.
- Logo footer tetap `<span>` teks `FRESH` / `Consultant`.
- Badge "Terdaftar di" tetap `assets/images/badge-alpk3.svg`.
- PHP pakai indentasi tab; lint `phpcs --standard=WordPress wp-content/themes/fresh-consultant`.
- Tidak ada git repo dan tidak ada test runner. Commit step N/A. Verifikasi = `php -l`, `phpcs`, grep, screenshot.
- URL verifikasi: `http://localhost:8080/pelatihan/ahli-k3-umum/`.
- Naikkan `FC_THEME_VERSION` `1.0.1` menjadi `1.0.2` untuk cache bust.

## Review Focus

- Email `fresh_consultant@yahoo.com` di kolom 232px tidak overflow di 1440/1024.
- Dua grup badge saat 768/560 tidak tumpang tindih.
- Nilai info bar panjang ("2 - 4 September 2026") tidak overflow kolom 216px atau mobile 375.
- Info bar dengan 1-2 item (meta kosong) tetap rata kiri, tidak melar.
- `margin-top: 96px` footer tidak menambah pita putih aneh di single-pelatihan.

## File Structure

**Modify**
- `wp-content/themes/fresh-consultant/footer.php` — markup footer.
- `wp-content/themes/fresh-consultant/template-parts/single/info-bar.php` — markup info bar.
- `wp-content/themes/fresh-consultant/style.css` — blok footer `363-488`, info bar `931-993`, responsif `1256-1296`, `1795-1853`, header version `7`.
- `wp-content/themes/fresh-consultant/functions.php` — versi `12`.

**Create**
- `wp-content/themes/fresh-consultant/assets/images/badge-iso-9001.svg`
- `wp-content/themes/fresh-consultant/assets/images/badge-iso-45001.svg`

---

### Task 1: Tambah aset badge ISO

**Files:**
- Create: `wp-content/themes/fresh-consultant/assets/images/badge-iso-9001.svg`
- Create: `wp-content/themes/fresh-consultant/assets/images/badge-iso-45001.svg`
- Test: cek file + parse XML (inline command)

**Interfaces:**
- Produces: aset `fc_asset('images/badge-iso-9001.svg')` dan `fc_asset('images/badge-iso-45001.svg')` untuk Task 2.

- [x] **Step 1: Cek aset belum ada (gagal)**

```bash
test -f wp-content/themes/fresh-consultant/assets/images/badge-iso-9001.svg
```
Expected: exit non-zero (file belum ada).

- [x] **Step 2: Tulis `badge-iso-9001.svg`**

```xml
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" role="img" aria-label="ISO 9001:2015">
	<circle cx="32" cy="32" r="30" fill="#ffffff" stroke="#111B2C" stroke-width="2"/>
	<text x="32" y="31" text-anchor="middle" font-family="Poppins, sans-serif" font-size="15" font-weight="700" fill="#111B2C">ISO</text>
	<text x="32" y="45" text-anchor="middle" font-family="Poppins, sans-serif" font-size="8" font-weight="600" fill="#111B2C">9001:2015</text>
</svg>
```

- [x] **Step 3: Tulis `badge-iso-45001.svg`**

```xml
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" role="img" aria-label="ISO 45001:2018">
	<circle cx="32" cy="32" r="30" fill="#ffffff" stroke="#111B2C" stroke-width="2"/>
	<text x="32" y="31" text-anchor="middle" font-family="Poppins, sans-serif" font-size="15" font-weight="700" fill="#111B2C">ISO</text>
	<text x="32" y="45" text-anchor="middle" font-family="Poppins, sans-serif" font-size="8" font-weight="600" fill="#111B2C">45001:2018</text>
</svg>
```

- [x] **Step 4: Verifikasi file + XML valid**

```bash
python3 - <<'PY'
import glob, xml.dom.minidom
for f in glob.glob('wp-content/themes/fresh-consultant/assets/images/badge-iso-*.svg'):
    xml.dom.minidom.parse(f)
    print('ok', f)
PY
```
Expected: dua baris `ok ...`.

- [x] **Step 5: Commit**

N/A — bukan git repo.

---

### Task 2: Refactor markup footer

**Files:**
- Modify: `wp-content/themes/fresh-consultant/footer.php:11-60`
- Test: `php -l` + grep kontrak

**Interfaces:**
- Consumes: aset dari Task 1.
- Produces DOM: `.fc-footer__meta`, `.fc-footer__badges` berisi dua `.fc-footer__badge-group`, `.fc-footer__badge-row`, tetap memakai `.fc-footer__brand`, `.fc-footer__col`, `.fc-footer__icon`.

- [x] **Step 1: Cek markup lama (gagal)**

```bash
grep -q "fc-footer__meta" wp-content/themes/fresh-consultant/footer.php
```
Expected: exit non-zero (belum ada).

- [x] **Step 2: Bungkus meta + pecah badge**

Ganti blok dari `<div class="fc-footer__brand">` sampai penutup `</div>` setelah badge dengan struktur ini (nav/contact di bawahnya tidak diubah):

```php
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
```

- [x] **Step 3: Verifikasi PHP + kontrak DOM**

```bash
php -l wp-content/themes/fresh-consultant/footer.php
grep -q "fc-footer__meta" wp-content/themes/fresh-consultant/footer.php && echo meta-ok
grep -q "badge-iso-9001.svg" wp-content/themes/fresh-consultant/footer.php && echo iso1-ok
grep -q "badge-iso-45001.svg" wp-content/themes/fresh-consultant/footer.php && echo iso2-ok
grep -q "badge-hse.svg" wp-content/themes/fresh-consultant/footer.php || echo hse-removed
grep -c "fc-footer__badge-group" wp-content/themes/fresh-consultant/footer.php
```
Expected: `No syntax errors`, `meta-ok`, `iso1-ok`, `iso2-ok`, `hse-removed`, lalu `2`.

- [x] **Step 4: Commit**

N/A.

---

### Task 3: CSS footer desktop

**Files:**
- Modify: `wp-content/themes/fresh-consultant/style.css:363-488`
- Test: grep + screenshot 1440

**Interfaces:**
- Consumes: DOM Task 2.
- Produces: `.fc-footer__grid { grid-template-columns: minmax(0,1fr) 126px 232px; column-gap: 56px; }`, `.fc-footer__meta { max-width: 560px; }`, `.fc-footer__icon` lingkaran biru 38px.

- [x] **Step 1: Cek CSS lama (gagal)**

```bash
grep -A4 "\.fc-footer__grid" wp-content/themes/fresh-consultant/style.css | grep -q "126px"
```
Expected: exit non-zero.

- [x] **Step 2: Ganti seluruh blok footer `363-488`**

```css
/* Footer mirrors the design: brand block, navigation, and contact column. */
.fc-footer {
	margin-top: 96px;
	padding: 88px 0 70px;
	background: var(--fc-navy);
	color: #E7ECF5;
}

.fc-footer__grid {
	display: grid;
	grid-template-columns: minmax(0, 1fr) 126px 232px;
	column-gap: 56px;
}

.fc-logo--footer {
	color: #fff;
}

.fc-footer__meta {
	max-width: 560px;
}

.fc-footer__company {
	margin: 20px 0 0;
	padding-bottom: 16px;
	border-bottom: 1px solid rgba(255, 255, 255, 0.18);
	color: #fff;
	font-weight: 600;
	letter-spacing: 0.02em;
}

.fc-footer__address {
	max-width: 560px;
	margin: 16px 0 0;
	padding-bottom: 16px;
	border-bottom: 1px solid rgba(255, 255, 255, 0.18);
	color: #fff;
	font-size: 16px;
	line-height: 1.7;
}

.fc-footer__badges {
	display: flex;
	flex-wrap: wrap;
	align-items: flex-start;
	gap: 44px;
	margin-top: 24px;
	font-size: 14px;
}

.fc-footer__badge-group {
	display: flex;
	flex-direction: column;
	gap: 12px;
}

.fc-footer__badge-group p {
	margin: 0;
	color: #c7d2e4;
}

.fc-footer__badge-row {
	display: flex;
	align-items: center;
	gap: 12px;
}

.fc-footer__title {
	margin: 0 0 18px;
	font-size: 18px;
	color: #7495d3;
}

.fc-footer__links,
.fc-footer__contact {
	display: grid;
	gap: 14px;
	margin: 0;
	padding: 0;
	list-style: none;
	font-size: 16px;
}

.fc-footer__links a,
.fc-footer__contact a {
	color: #fff;
	text-decoration: none;
}

.fc-footer__contact {
	color: #fff;
}

.fc-footer__contact li {
	display: flex;
	gap: 12px;
	align-items: flex-start;
}

.fc-footer__icon {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	flex: 0 0 auto;
	width: 38px;
	height: 38px;
	border-radius: 50%;
	background: var(--fc-primary);
	color: #fff;
}

.fc-footer a:hover {
	color: #fff;
}

.fc-footer__bottom {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
	justify-content: space-between;
	gap: 16px;
	margin-top: 64px;
	padding-top: 24px;
	border-top: 1px solid rgba(255, 255, 255, 0.14);
	font-size: 16px;
}

.fc-footer__social {
	display: flex;
	gap: 10px;
	margin: 0;
	padding: 0;
	list-style: none;
}

.fc-footer__social a {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 32px;
	height: 32px;
	border-radius: 50%;
	background: var(--fc-primary);
	color: #fff;
}

.fc-footer__social a:hover {
	background: var(--fc-primary-dark);
}
```

- [x] **Step 3: Verifikasi aturan + screenshot 1440**

```bash
grep -A4 "\.fc-footer__grid" wp-content/themes/fresh-consultant/style.css | grep -q "126px" && echo grid-ok
grep -q "width: 38px" wp-content/themes/fresh-consultant/style.css && echo icon-ok
google-chrome --headless=new --no-sandbox --disable-gpu --hide-scrollbars --window-size=1440,7200 --screenshot=/tmp/opencode/footer-after.png "http://localhost:8080/pelatihan/ahli-k3-umum/" 2>/dev/null
```
Expected: `grid-ok`, `icon-ok`, screenshot dibuat. Cek visual: dua grup badge berdampingan dengan label di atas, dua garis pembatas, ikon kontak lingkaran biru, kolom Nav/Bantuan pindah ke kanan. Review Focus: email panjang tidak overflow; jarak sebelum footer tidak jadi pita putih aneh.

- [x] **Step 4: Commit**

N/A.

---

### Task 4: CSS footer responsif

**Files:**
- Modify: `wp-content/themes/fresh-consultant/style.css:1822-1824` (blok `@media (max-width: 768px)`)
- Modify: `wp-content/themes/fresh-consultant/style.css:1846-1848` (blok `@media (max-width: 560px)`)
- Test: screenshot 1024, 768, 375

**Interfaces:**
- Consumes: CSS Task 3.

- [x] **Step 1: Cek responsif lama (gagal)**

```bash
grep -A2 "\.fc-footer__grid" wp-content/themes/fresh-consultant/style.css | grep -q "grid-column"
```
Expected: exit non-zero.

- [x] **Step 2: Update blok 768**

```css
.fc-footer__grid {
	grid-template-columns: repeat(2, minmax(0, 1fr));
}

.fc-footer__brand {
	grid-column: 1 / -1;
}
```

- [x] **Step 3: Update blok 560**

```css
.fc-footer__grid {
	grid-template-columns: 1fr;
}

.fc-footer__badges {
	gap: 24px;
}
```

- [x] **Step 4: Verifikasi 1024/768/375**

```bash
for w in 1024 768 375; do
	google-chrome --headless=new --no-sandbox --disable-gpu --hide-scrollbars --window-size=${w},9000 --screenshot=/tmp/opencode/footer-${w}.png "http://localhost:8080/pelatihan/ahli-k3-umum/" 2>/dev/null
done
```
Expected: tiga screenshot. Cek Review Focus: badge wrap rapi, email tidak overflow, tidak ada tumpang tindih.

- [x] **Step 5: Commit**

N/A.

---

### Task 5: Refactor markup info bar

**Files:**
- Modify: `wp-content/themes/fresh-consultant/template-parts/single/info-bar.php:16-38` (ukuran ikon), `:52-62` (blok `<li>`)
- Test: `php -l` + grep

**Interfaces:**
- Produces DOM: `.fc-detail-info__item` flex-column; `.fc-detail-info__label.screen-reader-text`; `.fc-detail-info__value`.
- Consumes: `fc_card_meta()` (sudah ada).

- [x] **Step 1: Cek markup lama (gagal)**

```bash
grep -q 'width="18" height="18"' wp-content/themes/fresh-consultant/template-parts/single/info-bar.php
```
Expected: match ditemukan (masih lama; target baru belum terpenuhi).

- [x] **Step 2: Ubah ukuran ikon jadi 24**

Di tiga string `icon`, ganti `width="18" height="18"` menjadi `width="24" height="24"`.

- [x] **Step 3: Ubah `<li>` jadi ikon di atas nilai, label sr-only**

```php
<li class="fc-detail-info__item">
	<span class="fc-detail-info__icon"><?php echo $fc_item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static inline SVG markup. ?></span>
	<span class="fc-detail-info__text">
		<span class="fc-detail-info__label screen-reader-text"><?php echo esc_html( $fc_item['label'] ); ?></span>
		<span class="fc-detail-info__value"><?php echo esc_html( $fc_item['value'] ); ?></span>
	</span>
</li>
```

- [x] **Step 4: Verifikasi**

```bash
php -l wp-content/themes/fresh-consultant/template-parts/single/info-bar.php
grep -q 'width="24" height="24"' wp-content/themes/fresh-consultant/template-parts/single/info-bar.php && echo size-ok
grep -q 'fc-detail-info__label screen-reader-text' wp-content/themes/fresh-consultant/template-parts/single/info-bar.php && echo sr-ok
```
Expected: `No syntax errors`, `size-ok`, `sr-ok`.

- [x] **Step 5: Cek filter item kosong**

```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html post list --post_type=pelatihan --fields=ID,post_title --format=csv | head
docker exec wordpress-local wp --allow-root --path=/var/www/html post meta get <ID> _fc_metode
```
Expected: pilih satu post dengan meta kosong; info bar tidak menampilkan item kosong (kode `array_filter` tetap). Ini menutup Review Focus "1-2 item tetap rata kiri".

- [x] **Step 6: Commit**

N/A.

---

### Task 6: CSS info bar

**Files:**
- Modify: `wp-content/themes/fresh-consultant/style.css:931-993`
- Modify: `wp-content/themes/fresh-consultant/style.css:1271-1273` (blok 1024)
- Modify: `wp-content/themes/fresh-consultant/style.css:1285-1296` (blok 640)
- Test: grep + screenshot crop info bar

**Interfaces:**
- Consumes: DOM Task 5.

- [x] **Step 1: Cek CSS lama (gagal)**

```bash
grep -A6 "\.fc-detail-info {" wp-content/themes/fresh-consultant/style.css | grep -q "background: #fff"
```
Expected: match ditemukan (masih lama).

- [x] **Step 2: Ganti blok `931-993`**

```css
.fc-detail-info {
	position: relative;
	z-index: 10;
	margin-top: 0;
	background: var(--fc-surface-2);
	border-top: 1px solid var(--fc-border);
	border-bottom: 1px solid var(--fc-border);
}

.fc-detail-info__list {
	display: grid;
	grid-template-columns: repeat(3, minmax(0, 216px));
	justify-content: start;
	gap: 0;
	margin: 0;
	padding: 30px 0;
	list-style: none;
}

.fc-detail-info__item {
	display: flex;
	flex-direction: column;
	align-items: center;
	justify-content: center;
	gap: 10px;
	min-width: 0;
	text-align: center;
}

.fc-detail-info__item + .fc-detail-info__item {
	padding-left: 0;
	border-left: 0;
}

.fc-detail-info__icon {
	display: inline-flex;
	align-items: center;
	justify-content: center;
	width: 24px;
	height: 24px;
	color: var(--fc-text);
}

.fc-detail-info__icon svg {
	width: 24px;
	height: 24px;
}

.fc-detail-info__text {
	display: block;
}

.fc-detail-info__value {
	font-size: 16px;
	font-weight: 500;
	color: var(--fc-text);
}
```

Hapus rule `.fc-detail-info__label` lama (label kini sr-only).

- [x] **Step 3: Hapus override 1024**

Hapus rule `.fc-detail-info__item + .fc-detail-info__item { padding-left: 24px; }` di blok `@media (max-width: 1024px)`.

- [x] **Step 4: Update blok 640**

```css
.fc-detail-info__list {
	grid-template-columns: 1fr;
	gap: 20px;
	padding: 22px 0;
}

.fc-detail-info__item + .fc-detail-info__item {
	padding-top: 0;
	border-top: 0;
}
```

- [x] **Step 5: Verifikasi + crop**

```bash
grep -q "background: var(--fc-surface-2)" wp-content/themes/fresh-consultant/style.css && echo bg-ok
grep -q "repeat(3, minmax(0, 216px))" wp-content/themes/fresh-consultant/style.css && echo grid-ok
google-chrome --headless=new --no-sandbox --disable-gpu --hide-scrollbars --window-size=1440,7200 --screenshot=/tmp/opencode/detail-after.png "http://localhost:8080/pelatihan/ahli-k3-umum/" 2>/dev/null
python3 - <<'PY'
from PIL import Image
im=Image.open('/tmp/opencode/detail-after.png').convert('RGB')
im.crop((0,300,1440,700)).save('/tmp/opencode/infobar-after.png')
print('cropped')
PY
```
Expected: `bg-ok`, `grid-ok`, `cropped`. Cek visual: band `#F8FAFC`, ikon di atas nilai, tanpa lingkaran/garis vertikal, tiga kolom rata kiri lebar ~216px. Review Focus: nilai panjang tidak overflow di 375 (jalankan juga `--window-size=375,9000`).

- [x] **Step 6: Commit**

N/A.

---

### Task 7: Naikkan versi + verifikasi penuh

**Files:**
- Modify: `wp-content/themes/fresh-consultant/functions.php:12`
- Modify: `wp-content/themes/fresh-consultant/style.css:7`
- Test: PHP lint, phpcs, WP-CLI, screenshot

**Interfaces:**
- Consumes: semua task.

- [x] **Step 1: Ganti `1.0.1` menjadi `1.0.2`**

Di `functions.php`: `define( 'FC_THEME_VERSION', '1.0.2' );`. Di header `style.css`: `Version: 1.0.2`.

- [x] **Step 2: Lint + standar WordPress**

```bash
php -l wp-content/themes/fresh-consultant/footer.php
php -l wp-content/themes/fresh-consultant/template-parts/single/info-bar.php
php -l wp-content/themes/fresh-consultant/functions.php
phpcs --standard=WordPress wp-content/themes/fresh-consultant
```
Expected: tidak ada syntax error; phpcs tanpa error (warning dicek).

- [x] **Step 3: Pastikan tema tetap aktif + halaman render**

```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html option get stylesheet
curl -s "http://localhost:8080/pelatihan/ahli-k3-umum/" | grep -c "fc-footer__badge-group"
curl -s "http://localhost:8080/pelatihan/ahli-k3-umum/" | grep -c "fc-detail-info__value"
```
Expected: `fresh-consultant`, `2`, `3`.

- [x] **Step 4: Screenshot final 1440/1024/768/375**

```bash
for w in 1440 1024 768 375; do
	google-chrome --headless=new --no-sandbox --disable-gpu --hide-scrollbars --window-size=${w},9000 --screenshot=/tmp/opencode/final-${w}.png "http://localhost:8080/pelatihan/ahli-k3-umum/" 2>/dev/null
done
```
Expected: empat screenshot. Bandingkan footer dengan `images/Design1.3.png` dan info bar dengan `images/Design1.2.png`. Semua Review Focus lolos.

- [x] **Step 5: Commit**

N/A.

---

## Self-Review

**Spec coverage:** Footer (logo tetap teks, meta+dividers, 2 grup badge, ikon lingkaran, grid/padding/typography, responsif) ditangani Task 2-4. Info bar (band `#F8FAFC`, ikon atas-nilai, tanpa label visual, tanpa separator, 3 kolom 216px, responsif) ditangani Task 5-6. Aset ISO Task 1. Cache bust Task 7. Semua section tercakup.

**Step scan:** Tiap step punya satu aksi + hasil checkable. Nilai CSS/label/alt/ukuran eksplisit. Tidak ada "TBD".

**Type consistency:** Kelas footer dan info bar identik antara markup (Task 2/5) dan CSS (Task 3/4/6). `fc_asset()` dan `fc_card_meta()` sudah ada di theme.

**Review Focus tests:** Email overflow di Task 4 Step 4. Badge wrap di Task 4 Step 4. Nilai info bar panjang/mobile di Task 6 Step 5. Item kosong di Task 5 Step 5. Jarak sebelum footer di Task 3 Step 3.

**Proportion:** Plan memuat signature/aturan CSS dan markup final, bukan transkrip file penuh.
