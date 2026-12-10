#!/usr/bin/env bash
set -Eeuo pipefail

APP_DIR=/var/www/html
export WP_CLI_ALLOW_ROOT=1
export APACHE_RUN_USER="${APACHE_RUN_USER:-www-data}"
export APACHE_RUN_GROUP="${APACHE_RUN_GROUP:-www-data}"

cd "$APP_DIR"

# Jalankan setup resmi (copy core + generate wp-config.php + salts), tanpa start Apache.
# 'apache2 -v' memenuhi syarat blok setup lalu keluar bersih.
docker-entrypoint.sh apache2 -v >/dev/null 2>&1 || true

# Tunggu MariaDB siap
until wp db query "SELECT 1" --path="$APP_DIR" >/dev/null 2>&1; do
  echo "[wordpress] menunggu database ${WORDPRESS_DB_HOST} ..."
  sleep 2
done

# Install sekali (idempoten)
if ! wp core is-installed --path="$APP_DIR" >/dev/null 2>&1; then
  echo "[wordpress] menginstal WordPress ..."
  wp core install --path="$APP_DIR" \
    --url="${WORDPRESS_URL:-http://localhost:8080}" \
    --title="${WORDPRESS_TITLE:-WordPress Local}" \
    --admin_user="${WORDPRESS_ADMIN_USER:-admin}" \
    --admin_password="${WORDPRESS_ADMIN_PASSWORD:-admin}" \
    --admin_email="${WORDPRESS_ADMIN_EMAIL:-admin@example.com}" \
    --skip-email
fi

# Aktifkan tema dan isi konten demo (idempoten).
if ! wp theme is-active fresh-consultant --path="$APP_DIR" >/dev/null 2>&1; then
  wp theme activate fresh-consultant --path="$APP_DIR"
fi
wp fresh seed --path="$APP_DIR"
wp rewrite flush --hard --path="$APP_DIR"

# File bind-mount tetap milik host user
chown -R "${APACHE_RUN_USER}:${APACHE_RUN_GROUP}" "$APP_DIR" || true

exec "$@"
