#!/bin/sh
set -eu
: "${APP_KEY:?Set APP_KEY}" "${APP_URL:?Set APP_URL}"
if [ "$DB_CONNECTION" = sqlite ]; then
    export DB_DATABASE=/var/www/html/storage/app/private/kinoteka.sqlite
    mkdir -p storage/app/private
    touch "$DB_DATABASE"
    chown www-data:www-data storage/app/private "$DB_DATABASE"
    chmod 700 storage/app/private
    chmod 600 "$DB_DATABASE"
else
    : "${DB_HOST:?Set DB_HOST}" "${DB_DATABASE:?Set DB_DATABASE}" "${DB_USERNAME:?Set DB_USERNAME}" "${DB_PASSWORD:?Set DB_PASSWORD}"
fi
case "$PORT" in ''|*[!0-9]*) exit 1;; esac
printf 'Listen %s\n' "$PORT" > /etc/apache2/ports.conf
# Keep just prefork for mod_php, even when a host restores the Debian default module.
a2dismod -f mpm_event mpm_worker
a2enmod mpm_prefork
apache2ctl configtest
mkdir -p storage/app/public storage/api-docs
chown www-data:www-data storage/app/public storage/api-docs
artisan() { gosu www-data php artisan "$@"; }
artisan config:clear
artisan migrate --force --no-interaction
artisan kinoteka:catalog
if [ -n "${INITIAL_ADMIN_HASH:-}" ]; then
    artisan kinoteka:bootstrap-admin
    unset INITIAL_ADMIN_HASH
fi
artisan l5-swagger:generate
artisan config:cache
artisan view:cache
exec apache2-foreground
