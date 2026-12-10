# SDD ledger — plan: docs/superpowers/plans/2026-12-09-fresh-consultant-theme.md

Repo is not a git repository and the plan defers all git work, so there are no commits or BASE ranges. Each task records its verification commands and results instead.

## Task 1: complete (theme skeleton, tokens, glossary, ADRs)

- Ruling: created `assets/js/main.js` as a minimal stub even though it is not in Task 1's file list — `fc_enqueue_assets()` enqueues it, so a missing target would 404. Task 6 replaces the stub. Cost if wrong: negligible; the stub is overwritten.
- Verify: `wp theme list` → `fresh-consultant inactive`; `phpcs --standard=WordPress wp-content/themes/fresh-consultant` → exit 0.

## Task 2: complete (Poppins, photos, logo, badges, fc_asset)

- Poppins woff2 fetched as the Latin subset with a modern browser UA; `file` reports `Web Open Font Format (Version 2)` for all four weights.
- Nine JPEGs downloaded from Unsplash at requested widths; `file` reports valid JPEG. Source IDs recorded in Task 18 credit list.
- Ruling: SVG logo and badges are text/icon mocks using `currentColor`, not official brand artwork, per plan. Cost if wrong: visual mismatch only.
- Verify: `file assets/fonts/poppins/*.woff2` and `file assets/images/*` all valid; `phpcs` exit 0.

## Task 3: complete (CPT, taxonomies, default terms)

- Ruling: activated `fresh-consultant` during Task 3 instead of Task 6 — CPT/taxonomies only register when the theme is active, and Task 3's `post-type list` verification requires it. Task 6 re-activates and re-verifies. Cost if wrong: front-end is unstyled until later tasks.
- Ruling: `fc_maybe_create_default_terms()` calls `fc_register_taxonomies()` when the taxonomy is absent, because `after_switch_theme` can fire after `init`; without it `wp_insert_term` would fail on activation. Cost if wrong: none; the guard is inert once registered.
- Ruling: plan Task 3 lists `inc/setup.php` as modified, but the hook lives in `functions.php` per Step 3; setup.php needed no change. Cost if wrong: none; behavior matches the interface.
- Verify: `post-type list` → `pelatihan true`, `pendaftaran false`; `taxonomy list` → four taxonomies on `pelatihan`; term lists → Sertifikasi/Non Sertifikasi, K3 & Safety, Online/Tatap Muka, Yogyakarta; create+delete test post → ID 8, count 1 then removed; `phpcs` exit 0.

## Task 4: complete (meta box, parsers, template tags)

- Ruling: Step 3 says `fc_parse_jadwal` needs at least 3 columns, but Step 4's own fixture `"12 - 16 Agustus 2026|-"` has 2 columns and expects 2 valid rows. Ruled: accept 2+ columns, missing city becomes `''`, rows with fewer than 2 skipped. Cost if wrong: a 2-column schedule row renders with an empty city cell.
- Ruling: renamed the third `fc_get_meta()` parameter from `$default` (reserved keyword warning) to `$fallback`. Positional calls are unchanged and none of the plan's callers use named arguments. Cost if wrong: a named-argument call using `default:` would break; none exist.
- Verify: `fc_parse_modul` → 2 groups, items exact; `fc_parse_jadwal` → 2 valid rows, `rusak` skipped; `phpcs` exit 0 after adding nonce/sanitisation ignore comments and renaming the parameter.

## Task 5: complete (filter params and query builder)

- Ruling: `$_GET` reads in `fc_get_filter_params()` are read-only display filters, so the nonce sniff is disabled around that array, and the intentional `tax_query` is exempted from the slow-query warning. Cost if wrong: none; no state changes and no injection surface (values sanitised).
- Verify: filter eval → params `s=K3, metode=online, urutkan=judul`, `found_posts=0` with no error; fallback `urutkan=drop table` → `terbaru`; `phpcs` exit 0.

## Task 6: complete (header, footer, nav, search overlay, JS, base CSS)

- Ruling: the logo is rendered as text (`.fc-logo__fresh` / `.fc-logo__consultant`), not as `<img src="logo.svg">`, because an external SVG cannot inherit `currentColor` and the transparent home header needs a white logo. `logo.svg` remains a shipped asset. Cost if wrong: the wordmark lacks the oval stroke from the design; rest stays readable.
- Ruling: the search overlay is `hidden` without JavaScript, so search is a JS-only enhancement (the plan only requires no-JS for the registration form). Cost if wrong: a no-JS visitor cannot open the overlay; the primary nav and content still work.
- Ran `phpcbf` on `main.js` (4 assignment-alignment warnings) and `style.css` (trailing whitespace); both files otherwise hand-written.
- Verify: `curl /` contains `Beranda`, `Tentang Kami`, `Hubungi Kami`, `PT FRESH GALANG MANDIRI`, `fc-search-overlay`, `fc-nav__toggle`, `fc-footer`; no PHP warning in HTML; `node --check main.js` ok; `phpcs` exit 0.

## Task 7: complete (home hero, search, filter bar, cards)

- Ruling: card markup lives in `fc_render_pelatihan_card()` in `inc/template-tags.php`, not `template-parts/card/pelatihan.php` as the file list says; the interface (function signature and markup) is satisfied and AJAX reuses it. Cost if wrong: no separate overridable partial for the card.
- Ruling: `fc_render_pelatihan_card()` second parameter renamed from `$echo` to `$output`; phpcs flags `echo` and `print` as reserved keywords. Positional calls are unchanged.
- Hero uses `hero-home.jpg` with gradient overlay; the filter form posts `s`, `kategori`, `metode`, `jenis`, `lokasi`, `urutkan` and keeps selected values from `fc_get_filter_params()`.
- Verify: `curl /` contains `Cari pelatihan atau kompetensi`, `Cari Pelatihan`, `Kategori`, `Metode`, `Sertifikasi`, `Lokasi`, `Urutkan`; a test post with thumbnail and terms rendered `fc-card` and its title; no PHP warning; `node --check` ok; `phpcs` exit 0.

## Task 8: complete (two sections, independent pagination)

- Ruling: `fc_pagination()` and grid rendering live in `inc/template-tags.php` and `template-parts/home/grid-section.php`; `template-parts/home/pagination.php` was not created because pagination is one reusable function and the interface is satisfied. Cost if wrong: no separate overridable partial.
- Ruling: `fc_build_pelatihan_query()` applies `params['jenis']` only when `$jenis_slug === ''`. Sections already pass their own jenis slug, so this avoids a conflicting second jenis tax clause.
- Ruling: all four taxonomies set `query_var => false`. Filter params `metode` and `lokasi` match taxonomy names; with query_var enabled, `?metode=online` hijacked the front page and served the `metode` taxonomy archive instead of `front-page.php`. Cost if wrong: `?metode=` / `?lokasi=` taxonomy-archive lookups are disabled; no template or link in this theme uses them.
- Verify: 60 Sertifikasi + 60 Non Sertifikasi test posts rendered 12 cards per section; `?sert_paged=2&non_paged=3&metode=online&urutkan=judul` preserved all four params in links, showed two pagination navs and pages 1–5; no PHP warning; `phpcs` exit 0.

## Task 9: complete (AJAX filter, nonce)

- `fc_ajax_filter()` uses `check_ajax_referer('fc_filter','nonce')`, renders both grids and paginations with output buffering, and returns `wp_send_json_success` with `html_sert`, `html_non`, `pag_sert`, `pag_non`, `count_sert`, `count_non`.
- Filter form includes `wp_nonce_field('fc_filter','nonce',false)`; JS intercepts submit, swaps section HTML and pagination, updates the URL with `history.pushState`, shows a loading status, and falls back to a normal submit if fetch fails.
- Verify: valid nonce POST → HTTP 200 `{"success":true,...}` with `html_sert`; `nonce=salah` → HTTP 403; `phpcs` exit 0.
- Cleanup: all `_fc_test` posts and the test attachment deleted; `pelatihan` count 0.

## Task 10: complete (detail shell, info bar, tabs, sidebar form)

- Ruling: the plan's verification URL `?pelatihan=ID` returns 404 because `pelatihan` is the CPT query var; the CPT single itself renders via `get_permalink()`. The registration CTA originally reused the same name and also 404'd; it was corrected to `pelatihan_id` in the 2026-12-10 follow-up. Cost if wrong: old `?pelatihan=` registration links keep returning 404; the theme now emits only `pelatihan_id`.
- Info bar hides empty items and the whole bar when all three are empty; the no-meta post renders no `fc-detail-info`.
- Sidebar form posts to `admin-post.php` with action `fc_pendaftaran`, nonce `fc_pendaftaran`, and honeypot `fc_website`.
- Verify: main detail HTTP 200; labels `Tentang Pelatihan`, `Overview`, `Kurikulum`, `Persyaratan`, `Fasilitas`, `Training Method`, `Jadwal`, `Daftar Pelatihan Sekarang` all present; no-meta detail 200 with info bar count 0; no PHP warnings; `phpcs` exit 0.

## Task 11: complete (accordion, lists, schedule, related)

- Accordion renders all groups server-side; JS collapses all but the first and keeps `aria-expanded` in sync.
- `list-card` is reused for Persyaratan, Fasilitas, Training Method; `jadwal-table` renders the empty row when parsing yields nothing; related is limited to 3 and excludes the current post, with a latest-3 fallback when the category query is empty.
- Verify: full-meta detail shows `Kelompok Dasar`, `Kelompok Penunjang`, `Persyaratan Peserta`, `Training Method`, `Jadwal Pelatihan Tersedia`, `Pelatihan yang Mungkin Anda Butuhkan`; after `_fc_jadwal=rusak` and empty `_fc_modul`, page is 200, shows `Belum ada jadwal`, has no `fc-accordion`, no PHP warning; related section has 3 cards and not the current title; `phpcs` exit 0.

## Task 12: complete (validation, save, email, admin UX)

- `fc_handle_pendaftaran()` validates then saves; email is best-effort and `_fc_email_sent` stores `1`/`0`; a mail failure never blocks the submission.
- Ruling: email is validated from `sanitize_text_field` input, not `sanitize_email` first, because `sanitize_email('bukan-email')` returns an empty string and turned the format error into a misleading "wajib diisi" error. `sanitize_email` runs only when storing a valid address.
- Notices use a random `fc_notice` cookie token plus a 60-second transient; reading the notice clears it.
- Admin UX: list columns Perusahaan/Email/HP/Pelatihan/Sumber/Tanggal and a read-only 9-row meta box.
- Verify: valid handler → `success=true`, id 136, count 0→1, meta exact, `_fc_sumber=pendaftaran`, `_fc_email_sent=0`; invalid email → `errors.email=Format email tidak valid.`; honeypot → `errors.fc_website`; missing nonce POST → 403; AJAX valid nonce → `{"success":true,...}`, wrong nonce → 403; notice set/get returns once then null; columns include all six custom keys; meta box 9 rows; `phpcs` exit 0.
- Cleanup: test pelatihan 131–135, test attachment, and test pendaftaran 136–137 deleted.

## Task 13: complete (registration page and wizard)

- Ruling: the plan's path URLs require a static front page and pretty permalinks; Pendaftaran (138), Artikel (139), and Home (144) were created and the options set during verification. Task 15 reuses them.
- Ruling: bootstrap sets `permalink_structure` to `/%postname%/` only when it is empty, so the path URLs hold on a fresh activation.
- Wizard keeps all three steps and the single submit in the DOM; JS hides steps 2–3 on init, so a no-JS user sees every field stacked with one submit.
- Ruling: page verification ran against `/pendaftaran/`; the detail CTA now passes `?pelatihan_id=<ID>`, prefill resolves the post title, and `judul_pelatihan` is the text fallback. The earlier `?pelatihan=<ID>` form 404'd because it collided with the CPT query var.
- Verify: `/pendaftaran/` 200 with `data-fc-step="1|2|3"`, fields `judul_pelatihan`, `nama`, `email`, and `Kirim Pendaftaran`; no step carries `hidden` server-side; no-JS POST → 302, count 0→1, next GET with the cookie shows `fc-notice--success` / `Pendaftaran berhasil dikirim`; AJAX → `{"success":true,...}` and count 1→2; `?judul_pelatihan=Ahli K3` fills the field; no PHP warning; `phpcs` exit 0.

## Task 14: complete (page, blog, archive, search, 404)

- Ruling: `wp page list` is not a registered command in this WP-CLI build; used `wp post list --post_type=page` for the Task 15 page check. The plan's status probes are unchanged.
- Added one shared `template-parts/content/post-card.php` (not in the plan file list) so home, archive, and search render the same article card without duplicate markup.
- Verify: `/artikel/` 200 and renders the article card/title after the static front page was set; `/?s=K3` 200 with both `Pelatihan` and `Artikel` sections, one pelatihan card and the article title; random path → 404 with `Halaman tidak ditemukan` / `Kembali ke Beranda`; `/tentang-kami/` 200 with placeholder content; no PHP warning; `phpcs` exit 0.
- Cleanup: temporary search pelatihan 142 and post 143 deleted.

## Task 15: complete (site bootstrap)

- Ruling: `wp theme activate fresh-consultant` only warns that the theme is already active, so `after_switch_theme` did not fire. The hook is registered in `inc/setup.php`; the function was run directly twice to prove idempotence. A fresh switch fires the same hook.
- `fc_bootstrap_site_content()` reuses pages by slug, creates the six starter pages, sets `show_on_front=page`, `page_on_front=Home`, `page_for_posts=Artikel`, assigns `page-pendaftaran.php` to Pendaftaran, and creates the Primary menu with six items.
- Verify: six starter pages present (plus WP defaults Sample Page/Privacy Policy), `page_on_front=144`, `page_for_posts=139`, `show_on_front=page`, permalink `/%postname%/`, Pendaftaran template `page-pendaftaran.php`, menu `Primary` count 6, `get_nav_menu_locations()` → `primary => 10`; `/`, `/pendaftaran/`, `/tentang-kami/`, `/artikel/`, `/aktivitas/`, `/kontak/` all 200; menu labels render; page count 8 after run 1 and 8 after run 2; `phpcs` exit 0.

## Task 16: complete (demo seeder 60 + 60)

- Ruling: `WP_CLI::add_command('fresh seed', 'FC_Seed_Command')` exposed the method as a subcommand (`wp fresh seed seed`). Registered `array('FC_Seed_Command', 'seed')` instead so the plan command `wp fresh seed [--force]` works. Cost: the class is not exposed as a multi-command namespace; no other subcommands are needed.
- Ruling: kept the plan file name `inc/seed.php`; the class-name file sniff is disabled with a targeted `phpcs:ignoreFile`. The `$global` parameter was renamed `$global_index`, and the two demo meta queries suppress the slow-query warning inline.
- Each post gets a reusable seeded attachment, one category, method, location, date, two schedule rows, curriculum/requirements/facilities/method meta, and `_fc_seeded=1`.
- Verify: `fresh seed` → 120 total, `Sertifikasi` 60 / `Non Sertifikasi` 60; sampled posts have thumbnail, date, and multi-row schedule; second run reports complete and does not add; `--force` deletes 120 and recreates 120; home shows 5 pages per section and page 5 returns 24 cards.
- Note: titles use level suffixes and 2027 dates so all 120 records stay unique and varied.

## Task 17: complete (responsive, motion, accessibility)

- Hamburger breakpoint moved from 900px to 1024px; added 768px and 560px overrides, two-column footer at 768px, stacked article card at 768px, two-up selects at 768px, and full-width selects at 560px.
- Added `fcInitReveal()` with IntersectionObserver, `.fc-reveal` / `.is-visible`, step/toast fade keyframes, and a `prefers-reduced-motion` guard in both CSS and JS.
- Added global `:focus-visible`, table `<caption>`, and footer link contrast; audited existing `aria-expanded`, `aria-live`, field labels, and image alt text.
- Verify: screenshots at 1440px and 390px for home, detail, and registration; CDP at 390px shows `scrollWidth=390` on all three with no page overflow; the tab strip scrolls inside its own container; `phpcs` exit 0.
- Remaining deviations: long pelatihan titles clip inside the sidebar title input (native input behavior); the provided registration photo differs from the design reference photo.

## Task 18: complete (README and final verification)

- Added root `README.md` and theme `readme.txt`; no Git repository was initialized.
- Verify: `phpcs` exit 0; `pelatihan` count 120; `/`, `/artikel/`, `/pendaftaran/`, `/?s=K3` → 200 and `/tidak-ada/` → 404; docker logs tail has no theme PHP fatal/warning; filter AJAX `success=true` with wrong nonce 403; page 5 returns 24 cards; no-JS form 302 with count 0→1; AJAX form `success=true` with count 1→2; registration test rows deleted (`pendaftaran=0`).
- Final screenshots were regenerated with `--virtual-time-budget=1500`; without it, headless capture caught the 0.25s wizard fade mid-animation.

## Follow-up 2026-12-10: registration CTA query arg

- Root cause: `?pelatihan=<ID>` collided with the CPT `pelatihan` query var. `/pendaftaran/` returned 200, but any `?pelatihan=` request returned 404 before the page template ran.
- Fix: the detail CTA in `single-pelatihan.php` and the prefill in `page-pendaftaran.php` now use `pelatihan_id`. CPT `query_var` was not changed and no compatibility redirect was added.
- Verify: detail CTA for `331` emits `?pelatihan_id=331`; the new URL returns 200 with the prefilled title; `/pendaftaran/?pelatihan=331` remains 404; `judul_pelatihan` fallback returns 200; no-JS submit 302 with count 0→1; AJAX `success=true` with count 1→2; test rows deleted (`pendaftaran=0`); `phpcs` exit 0; no PHP warning.

## Follow-up 2026-12-10: detail CTA color

- Root cause: `single-pelatihan.php` used `.fc-btn--green`; the CTA in `images/Design1.2.png` samples `#1D4EA3` (`--fc-primary`), the same color as the header CTA. The plan did not specify a color variant.
- Fix: the detail CTA now uses `.fc-btn--primary`; the unused `.fc-btn--green` rules were removed from `style.css`.
- Verify: no `fc-btn--green` remains; detail `331` emits the primary CTA with `?pelatihan_id=331`; screenshot pixel `(275,477)` is `(29,78,163)`; `phpcs` exit 0.

