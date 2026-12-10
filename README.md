# Fresh Consultant WordPress Theme

Classic WordPress theme for PT Fresh Galang Mandiri, a training and HSE
consultancy site. The repository is a local WordPress development site: only
`wp-content/` is mounted from the host, while WordPress core and
`wp-config.php` live inside the container.

## Prerequisites

- Docker and Docker Compose.

Node.js is not required to run the site. The theme is a classic theme with no
asset build step.

## Run The Site

```bash
docker compose -f docker-compose.local.yml up -d --build
```

The `-f` flag is required because the file is not `docker-compose.yml`. Compose
starts a local MariaDB service and a WordPress service; no external network or
database is needed.

The first boot imports `docker/db/init/wordpress_local.sql`, which contains the
WordPress install, the active `fresh-consultant` theme, and the seeded demo
content. If the snapshot is absent, the entrypoint installs WordPress and seeds
the demo content instead. Open http://localhost:8080 and sign in with `admin` /
`admin`.

If mounted files get the wrong owner, rebuild with your host IDs:

```bash
HOST_UID=$(id -u) HOST_GID=$(id -g) docker compose -f docker-compose.local.yml up -d --build
```

## Reset

The database lives in the `db_data` Docker volume. Removing the volume resets
WordPress to the committed snapshot on the next start:

```bash
docker compose -f docker-compose.local.yml down -v
docker compose -f docker-compose.local.yml up -d --build
```

Committed media lives in `wp-content/uploads/`. Restore it with Git if a local
test changed or removed those files:

```bash
git restore wp-content/uploads
```

## Database Snapshot

MariaDB imports `docker/db/init/wordpress_local.sql` automatically when the
`db_data` volume is empty. The snapshot contains 120 pelatihan, the starter
pages, menus, taxonomies, meta, attachment records, and theme options. The
matching media files are committed in `wp-content/uploads/`, so the restored
site does not depend on re-seeding.

The snapshot targets `http://localhost:8080`. If the port changes, regenerate
the snapshot or run a database search-replace for the old and new URLs.

The WordPress container does not include `mysqldump`, so regenerate the snapshot
from the database container:

```bash
docker compose -f docker-compose.local.yml exec -T db \
  mariadb-dump --protocol=socket -uroot -proot \
  --default-character-set=utf8mb4 --single-transaction --quick \
  --databases wordpress_local > docker/db/init/wordpress_local.sql
```

Changes made to the running database are not written back to the snapshot.
Re-export deliberately when a new snapshot is required.

## Theme Activation

The entrypoint activates the theme automatically. To activate it manually:

```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html theme activate fresh-consultant
```

Activating the theme runs `fc_bootstrap_site_content()`. It creates the starter
pages (Home, Pendaftaran, Tentang Kami, Artikel, Aktivitas, Kontak), sets the
static front page and posts page, assigns `page-pendaftaran.php` to Pendaftaran,
creates the Primary menu, and fills an empty `permalink_structure` with
`/%postname%/`. Existing pages are reused by slug, so the bootstrap is
idempotent.

## Demo Content

The SQL snapshot provides the demo content on first boot. The seeder remains a
fallback when the snapshot is absent. To run the seeder manually:

```bash
docker exec wordpress-local wp --allow-root --path=/var/www/html fresh seed
docker exec wordpress-local wp --allow-root --path=/var/www/html fresh seed --force
```

The seeder creates 60 `Sertifikasi` and 60 `Non Sertifikasi` pelatihan posts.
Every post gets a featured image, category, method, location, date, detail meta,
and the `_fc_seeded=1` marker. A second run without `--force` is a no-op;
`--force` deletes only seeded posts before recreating them. Seeded images are
uploaded from `wp-content/themes/fresh-consultant/assets/images`, so the
generated `wp-content/uploads/` directory is not committed.

## What Is Included

- Home page: hero, search, AJAX filters, two pelatihan sections with independent
  pagination, loading status, and URL history updates.
- Detail page: info bar, tabs, curriculum accordion, requirements, facilities,
  training method, schedule table, related cards, and a sidebar registration
  form.
- Registration: no-JS multi-field submit and an AJAX three-step wizard with
  validation, summary, toast, and a `fc_notice` cookie notice after redirect.
- Registration storage: `pendaftaran` custom post type with admin columns and a
  read-only detail meta box; email delivery is best-effort.
- Blog, static page, archive, search, and 404 templates with a shared article
  card.
- Responsive layout at 1024/768/560 breakpoints, reveal animation guarded by
  `prefers-reduced-motion`, visible focus styles, skip link, and table caption.

## Theme Structure

```text
wp-content/themes/fresh-consultant/
├── assets/                 Fonts, images, and main.js
├── inc/                    CPTs, taxonomies, meta, query, forms, seed, bootstrap
├── template-parts/         Home, single, form, content, and header partials
├── front-page.php          Home page
├── single-pelatihan.php    Pelatihan detail
├── page-pendaftaran.php    Registration wizard
├── home.php, page.php, archive.php, search.php, 404.php
├── functions.php
└── style.css               Design tokens and all styles
```

The theme uses WordPress coding standards, tabs, the `fc_` prefix, the
`fresh-consultant` text domain, nonce checks, sanitization, and escaped output.

## Repository Scope

Committed:

- `wp-content/themes/fresh-consultant/`
- Demo media in `wp-content/uploads/`
- `docker/db/init/wordpress_local.sql`
- Docker configuration and the local entrypoint
- Setup and architecture documentation
- Design references in `images/`

Ignored:

- The inactive `ipsum` theme and stock `twentytwenty*` themes
- Stock `akismet` and `hello.php` plugins
- Generated WordPress data: upgrades, languages, and cache
- Local editor settings, logs, database dumps other than the init snapshot, and `.superpowers/`

New uploads created while testing are untracked. Review them before committing.

## Verification

```bash
phpcs --standard=WordPress wp-content/themes/fresh-consultant
node --check wp-content/themes/fresh-consultant/assets/js/main.js
docker exec wordpress-local wp --allow-root --path=/var/www/html theme list
docker exec wordpress-local wp --allow-root --path=/var/www/html post list --post_type=pelatihan --format=count
docker exec wordpress-local wp --allow-root --path=/var/www/html post list --post_type=attachment --format=count
docker logs wordpress-db-local 2>&1 | tail -30
docker logs wordpress-local 2>&1 | tail -50
```

There is no test runner or CI. Verify with WP-CLI, the site at
http://localhost:8080, and the container logs.

## Credits

- Poppins font, weights 400–700, from Google Fonts under the SIL Open Font
  License 1.1. Files live in `assets/fonts/poppins/`.
- Demo photography, logo, and certification badges are bundled project design
  assets. Confirm their production licensing before publishing the site.
- Design references: `images/Design1.1.png`, `images/Design1.2.png`, and
  `images/Design1.3.png`.

## AI Usage

This theme was implemented in an agentic coding session with AI assistance.
The human operator supplied the implementation plan, design references, and
acceptance criteria. The AI wrote and edited the theme code, seed command, and
documentation.

Everything was checked against the plan with WPCS, PHP/JS syntax checks,
WP-CLI data probes, HTTP requests for the no-JS and AJAX flows, container logs,
and headless Chrome screenshots at 1440px and 390px. Manual review covered the
final layout, copy, and the deviations recorded in
`docs/superpowers/plans/2026-12-09-fresh-consultant-theme.progress.md`.
