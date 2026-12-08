#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
sed -i "s/Listen [0-9]*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ -z "${DB_URL}" ] && [ -n "${DATABASE_URL}" ]; then
    export DB_URL="${DATABASE_URL}"
fi

if [ -z "${APP_KEY}" ]; then
    export APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
fi

php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force
php artisan db:seed --class=ProductionSeeder --force

exec apache2-foreground
