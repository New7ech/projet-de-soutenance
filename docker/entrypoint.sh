#!/bin/sh
set -e

cd /var/www/html

if [ ! -f .env ]; then
    cp .env.example .env
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwx storage bootstrap/cache

if ! grep -q '^APP_KEY=base64:' .env; then
    php artisan key:generate --force --ansi
fi

echo "Waiting for PostgreSQL..."
until pg_isready -h "${DB_HOST:-db}" -p "${DB_PORT:-5432}" -U "${DB_USERNAME:-sigedtour}" -d "${DB_DATABASE:-sigedtour}" >/dev/null 2>&1; do
    sleep 2
done

php artisan config:clear --ansi || true
php artisan migrate --force --seed --ansi
php artisan cache:clear --ansi || true
php artisan storage:link --ansi || true

exec "$@"
