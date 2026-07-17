#!/bin/sh
set -e

if [ ! -f /var/www/vendor/autoload.php ]; then
    composer install --no-interaction --optimize-autoloader
fi

php artisan key:generate --ansi --force || true

attempts=0
until php artisan migrate --force; do
    attempts=$((attempts + 1))
    if [ "$attempts" -ge 10 ]; then
        echo "Migration failed after $attempts attempts. Proceeding anyway."
        break
    fi
    echo "Waiting for database connection... ($attempts)"
    sleep 5
done

php artisan db:seed --force || true

exec php-fpm
