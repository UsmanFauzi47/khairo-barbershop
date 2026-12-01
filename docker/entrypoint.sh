#!/usr/bin/env bash
set -e

PORT_TO_USE="${PORT:-10000}"

# Configure Apache to listen on Render's injected PORT
sed -i "s/80/${PORT_TO_USE}/g" /etc/apache2/ports.conf /etc/apache2/sites-available/000-default.conf

# Trust Render's reverse-proxy so HTTPS URLs & redirects work correctly
php artisan config:clear

# Cache for performance (route:cache requires no closures in route files)
php artisan route:cache
php artisan view:cache

# Run migrations (idempotent — safe on every restart)
php artisan migrate --force

# Seed initial data (seeder has Service::count() guard — safe to re-run)
php artisan db:seed --force

exec apache2-foreground
