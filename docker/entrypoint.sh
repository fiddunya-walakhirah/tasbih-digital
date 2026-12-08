#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"
sed -i "s/Listen [0-9]*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

if [ -z "${DB_URL}" ] && [ -n "${DATABASE_URL}" ]; then
    export DB_URL="${DATABASE_URL}"
fi

# Ensure APP_KEY is a valid 32-byte key for AES-256-CBC (handles Render generateValue: true)
export APP_KEY="$(php -r '
    $key = getenv("APP_KEY") ?: "";
    if (str_starts_with($key, "base64:")) {
        $raw = base64_decode(substr($key, 7), true);
        if ($raw !== false && strlen($raw) === 32) {
            echo $key;
            exit(0);
        }
    } elseif (strlen($key) === 32) {
        echo $key;
        exit(0);
    }
    $seed = $key !== "" ? $key : random_bytes(32);
    echo "base64:" . base64_encode(hash("sha256", $seed, true));
')"

php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan migrate --force
php artisan db:seed --class=ProductionSeeder --force

exec apache2-foreground
