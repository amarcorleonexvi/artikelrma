#!/usr/bin/env bash
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on the platform-provided PORT (Render/Koyeb)
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage and cache directories exist and are writable
mkdir -p storage/framework/{sessions,views,cache} storage/logs storage/app/public bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Fallback for SQLite if no external DB is configured
if [ "${DB_CONNECTION:-sqlite}" = "sqlite" ]; then
    DB_FILE="${DB_DATABASE:-database/database.sqlite}"
    mkdir -p "$(dirname "$DB_FILE")"
    touch "$DB_FILE"
    chown www-data:www-data "$DB_FILE"
fi

# Create storage symlink if missing
php artisan storage:link || true

# Run migrations and cache configuration for production
php artisan migrate --force || true
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec apache2-foreground
