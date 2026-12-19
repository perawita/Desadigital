#!/usr/bin/env bash
set -e

cd /var/www/html

# Ensure .env exists inside container
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# Generate APP_KEY if missing
if ! grep -q "^APP_KEY=base64:" .env 2>/dev/null; then
    php artisan key:generate --force --no-interaction || true
fi

# Wait for MariaDB/MySQL to be ready
if [ -n "${DB_HOST:-}" ]; then
    echo "Waiting for database at ${DB_HOST}:${DB_PORT:-3306}..."
    for i in $(seq 1 30); do
        if mysqladmin ping --skip-ssl -h"${DB_HOST}" -P"${DB_PORT:-3306}" -u"${DB_USERNAME:-root}" -p"${DB_PASSWORD:-}" --silent 2>/dev/null; then
            echo "Database is ready."
            break
        fi
        sleep 2
    done
fi

# Run migrations for control & shared databases
php artisan migrate --force --no-interaction || true

# Clear stale caches
php artisan optimize:clear || true

# Ensure storage permissions
chown -R www-data:www-data storage bootstrap/cache || true

exec "$@"
