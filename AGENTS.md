# AGENTS.md

Local WordPress development site. This repo holds `wp-content/` and Docker config; WordPress core and `wp-config.php` live inside the container, not here.

## Language

- Every response to the user (explanations, questions, plans, reviews) is written in Indonesian.
- Thinking and displayed thoughts are also written in Indonesian; every interaction in the TUI uses Indonesian.
- English is only for: code, variable/function names, commit messages, and technical documentation.
- GitHub issue and PR titles and bodies always use standard English.
- Code comments are added only when requested; existing Indonesian comments remain as they are.

## Run the site

- Container `wordpress-local`: http://localhost:8080, admin `admin` / `admin`.
- Start or rebuild: `docker compose -f docker-compose.local.yml up -d --build`
  - `-f` is required; the file is not `docker-compose.yml`.
  - Compose starts its own MariaDB service on a local Docker network. No external network or database is required. DB `wordpress_local`, user/password `root`/`root`.
- First boot installs WordPress, activates `fresh-consultant`, and seeds demo content through `docker/entrypoint.local.sh`; do not install manually.
- Reset the database with `docker compose -f docker-compose.local.yml down -v`. Remove `wp-content/uploads` to clear seeded media.
- Only `./wp-content` is mounted. Core and `wp-config.php` reset on container recreation; edit only `wp-content/`.
- Mounted-file permission errors: rebuild with `HOST_UID=$(id -u) HOST_GID=$(id -g) docker compose -f docker-compose.local.yml up -d --build`.

## WP-CLI

`docker exec wordpress-local wp --allow-root --path=/var/www/html <command>`

## Theme work

Active theme is custom `fresh-consultant`, a classic theme with no Node build step. `ipsum` and the `twentytwenty*` themes are not part of the deliverable.

- Theme PHP uses tabs and WordPress coding standards. Root `.editorconfig` says 2 spaces; it does not govern theme PHP.
- Lint: `phpcs --standard=WordPress wp-content/themes/fresh-consultant`
- Syntax check: `node --check wp-content/themes/fresh-consultant/assets/js/main.js`
- Demo seed: `docker exec wordpress-local wp --allow-root --path=/var/www/html fresh seed --force`

## Repository scope

- Commit `wp-content/themes/fresh-consultant/`, Docker configuration, documentation, and design references in `images/`.
- Do not commit `wp-content/themes/ipsum/`, stock themes/plugins, `wp-content/uploads/`, `wp-content/upgrade/`, `wp-content/languages/`, `node_modules/`, `.superpowers/`, or `.vscode/`.

## Verification

No test runner or CI. Verify with WP-CLI (e.g. `wp theme list`), the site at `localhost:8080`, and `docker logs wordpress-local`.
