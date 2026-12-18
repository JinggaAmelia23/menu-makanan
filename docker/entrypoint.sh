#!/bin/sh
set -e

if [ -z "$APP_KEY" ]; then
    echo "APP_KEY belum diisi di .env" >&2
    exit 1
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force

chown -R www-data:www-data storage bootstrap/cache

exec "$@"
