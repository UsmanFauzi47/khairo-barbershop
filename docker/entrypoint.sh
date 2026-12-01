#!/usr/bin/env bash
set -e

PORT_TO_USE="${PORT:-10000}"

# Configure Apache to listen on Render's injected PORT
sed -i "s/80/${PORT_TO_USE}/g" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf

# Clear stale caches and run migrations + idempotent seed
php artisan config:clear
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan db:seed --force

exec apache2-foreground
