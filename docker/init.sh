#!/bin/sh
set -eu
cd "$(dirname "$0")/.."
umask 077
set -C
domain=${1:-}
url=http://127.0.0.1:8080
if [ -n "$domain" ]; then
  case "$domain" in *[!a-zA-Z0-9.-]*|-*|.*|*.) echo "Expected a hostname" >&2; exit 1;; esac
  url="https://$domain"
fi
if [ -e .env.docker ]; then echo '.env.docker already exists. Existing keys preserved.'; exit 0; fi
key=$(openssl rand -base64 32)
password=$(openssl rand -hex 24)
root=$(openssl rand -hex 32)
cat > .env.docker <<END
KINOTEKA_KEY=base64:$key
KINOTEKA_DB_PASSWORD=$password
KINOTEKA_ROOT_PASSWORD=$root
KINOTEKA_URL=$url
SITE_DOMAIN=$domain
MAIL_MAILER=log
MAIL_FROM_ADDRESS=hello@example.com
END
