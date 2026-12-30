#!/bin/sh
set -e

# Render tells the container which port to listen on
PORT="${PORT:-10000}"
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

php artisan migrate --force
php artisan db:seed --class=AdminSeeder --force
php artisan config:cache
php artisan view:cache
php artisan storage:link || true

# The commands above ran as root, so give the web user its files back
chown -R www-data:www-data storage bootstrap/cache

exec apache2-foreground
