#!/bin/sh
set -e

cd /var/www/html

# storage/framework is a named volume: make sure Laravel's folders exist.
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/framework/testing

# Only the main app container prepares the environment; the queue worker
# waits for it (depends_on: service_healthy) and skips this block.
if [ "${ZEUS_BOOTSTRAP:-0}" = "1" ]; then
    # vendor/ is a named volume that survives image rebuilds, so reinstall
    # only when composer.lock changed since the last install.
    LOCK_HASH="$(sha1sum composer.lock | cut -d' ' -f1)"
    if [ ! -f vendor/autoload.php ] || [ "$(cat vendor/.composer-lock-hash 2>/dev/null)" != "$LOCK_HASH" ]; then
        echo "[zeus] installing composer dependencies..."
        composer install --no-interaction --no-progress --prefer-dist
        echo "$LOCK_HASH" > vendor/.composer-lock-hash
    fi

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

    # Precompile routes, events and views: fewer files to read per request.
    # (Config is not cached so .env edits and the test suite keep working.)
    php artisan route:cache --no-interaction >/dev/null
    php artisan event:cache --no-interaction >/dev/null
    php artisan view:cache --no-interaction >/dev/null
elif [ ! -f vendor/autoload.php ]; then
    echo "[zeus] waiting for dependencies (installed by the app container)..."
    while [ ! -f vendor/autoload.php ]; do sleep 2; done
fi

# Only the writable dirs inside the volumes / storage, not the whole tree.
chown -R www-data:www-data storage/framework storage/logs bootstrap/cache 2>/dev/null || true

exec docker-php-entrypoint "$@"
