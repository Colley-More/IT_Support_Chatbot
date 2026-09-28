#!/bin/bash
set -e

PORT="${PORT:-80}"

# Configure Apache port
sed -i "s/80/${PORT}/g" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf

# Ensure storage directories exist and permissions are set
mkdir -p storage/framework/{sessions,views,cache} storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Create storage symlink
php artisan storage:link --no-interaction || true

# Run database migrations if database config is provided
if [ -n "$DB_HOST" ] || [ -n "$DATABASE_URL" ] || [ -n "$DB_URL" ]; then
    echo "Executing database migrations..."
    php artisan migrate --force || true

    if [ "$RUN_SEEDERS" = "true" ]; then
        echo "Executing AdminUserSeeder..."
        php artisan db:seed --class=AdminUserSeeder --force || true
    fi
fi

# Cache config, routes, and views if APP_KEY is set
if [ -n "$APP_KEY" ]; then
    echo "Caching Laravel configuration and routes..."
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

echo "Starting web server on port ${PORT}..."
exec apache2-foreground