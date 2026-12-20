#!/bin/sh
set -eu
: "${APP_KEY:?Set APP_KEY}" "${APP_URL:?Set APP_URL}" "${DB_HOST:?Set DB_HOST}" "${DB_DATABASE:?Set DB_DATABASE}" "${DB_USERNAME:?Set DB_USERNAME}" "${DB_PASSWORD:?Set DB_PASSWORD}"
case "$PORT" in ''|*[!0-9]*) exit 1;; esac
printf 'Listen %s\n' "$PORT" > /etc/apache2/ports.conf
mkdir -p storage/app/public storage/api-docs
chown www-data:www-data storage/app/public storage/api-docs
artisan() { gosu www-data php artisan "$@"; }
artisan config:clear
artisan migrate --force --no-interaction
artisan kinoteka:catalog
artisan l5-swagger:generate
artisan config:cache
artisan view:cache
exec apache2-foreground
