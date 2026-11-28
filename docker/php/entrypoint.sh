#!/bin/sh
set -e

cd /var/www/html

# The project directory is bind-mounted over the image in docker-compose, which
# hides the vendor/ built into the image. Install dependencies on first start.
if [ ! -f vendor/autoload.php ]; then
    echo "[zeus] vendor/ not found, running composer install..."
    composer install --no-interaction --no-progress --prefer-dist
fi

# Only the main app container prepares the environment; the queue worker
# waits for it (depends_on: service_healthy) and skips this block.
if [ "${ZEUS_BOOTSTRAP:-0}" = "1" ]; then
    if [ ! -f .env ]; then
        echo "[zeus] .env not found, copying from .env.example"
        cp .env.example .env
    fi

    if ! grep -qE '^APP_KEY=.+' .env && [ -z "${APP_KEY:-}" ]; then
        echo "[zeus] generating APP_KEY"
        php artisan key:generate --force --no-interaction
    fi

    if [ "${ZEUS_MIGRATE:-1}" = "1" ]; then
        php artisan migrate --force --no-interaction
    fi
fi

chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

exec docker-php-entrypoint "$@"
