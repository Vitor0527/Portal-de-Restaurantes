#!/bin/sh
set -eu

cd /var/www/html
: "${APP_KEY:?Set APP_KEY in the Render environment}"
: "${DB_HOST:?Set DB_HOST in the Render environment}"

PORT="${PORT:-10000}"
case "$PORT" in
    ''|*[!0-9]*) echo "PORT must be numeric" >&2; exit 1 ;;
esac
if [ "$PORT" -lt 1 ] || [ "$PORT" -gt 65535 ]; then
    echo "PORT must be between 1 and 65535" >&2
    exit 1
fi

if [ "${APP_ENV:-production}" = "production" ]; then
    if [ "${APP_DEBUG:-false}" != "false" ]; then
        echo "APP_DEBUG must be false in production" >&2
        exit 1
    fi
    if [ -z "${MYSQL_ATTR_SSL_CA:-}" ] || [ ! -r "$MYSQL_ATTR_SSL_CA" ]; then
        echo "Provide the Aiven CA certificate through MYSQL_ATTR_SSL_CA" >&2
        exit 1
    fi
fi

sed -i "s/^Listen .*/Listen $PORT/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:10000>/<VirtualHost *:$PORT>/" /etc/apache2/sites-available/000-default.conf

php artisan config:cache
php artisan migrate --force --no-interaction
if [ "${SEED_SAMPLE_DATA:-false}" = "true" ]; then
    php artisan db:seed --class=RestaurantSeeder --force --no-interaction
fi
php artisan route:cache
php artisan view:cache
chown -R www-data:www-data storage bootstrap/cache

exec "$@"
