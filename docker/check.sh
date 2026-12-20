#!/bin/sh
set -eu
url=${1:-http://127.0.0.1:8080}
for path in /up / /movies /movies/interstellar /admin/login /api/documentation /client /api/movies/interstellar; do
    status=$(curl --max-time 15 -sS -o /dev/null -w '%{http_code}' "$url$path")
    printf '%s %s\n' "$status" "$path"
    test "$status" = 200
done
curl -fsS "$url/api/movies/interstellar" | grep -q '"slug":"interstellar"'
test "$(curl -sS -o /dev/null -w '%{http_code}' "$url/api/profile")" = 401
