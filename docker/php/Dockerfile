# syntax=docker/dockerfile:1

# PHP version is pinned to an exact patch release for reproducible builds.
# Bump PHP_VERSION here (and "config.platform.php" in composer.json) together.
ARG PHP_VERSION=8.4.27

FROM php:${PHP_VERSION}-fpm-alpine

# Runtime libraries kept in the final image; headers/compilers are installed
# as a virtual package and removed in the same layer.
RUN set -eux; \
    apk add --no-cache \
        fcgi \
        icu-libs \
        libpng \
        libpq \
        libxml2 \
        libzip \
        oniguruma \
        tzdata; \
    apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        icu-dev \
        libpng-dev \
        libxml2-dev \
        libzip-dev \
        oniguruma-dev \
        postgresql-dev; \
    docker-php-ext-install -j"$(nproc)" \
        bcmath \
        gd \
        intl \
        mbstring \
        opcache \
        pcntl \
        pdo_pgsql \
        pgsql \
        xml \
        zip; \
    apk del --no-network .build-deps; \
    rm -rf /tmp/* /var/cache/apk/*

COPY --from=composer:2.8 /usr/bin/composer /usr/bin/composer

COPY docker/php/conf.d/zeus.ini "$PHP_INI_DIR/conf.d/zz-zeus.ini"
COPY docker/php/php-fpm.d/zz-zeus.conf /usr/local/etc/php-fpm.d/zz-zeus.conf

WORKDIR /var/www/html

# Install dependencies first so this layer is cached until composer.* changes.
COPY composer.json composer.lock ./
RUN composer install --no-interaction --no-progress --no-scripts --no-autoloader --prefer-dist

COPY . .
RUN composer dump-autoload --optimize --no-interaction \
    && chown -R www-data:www-data storage bootstrap/cache

COPY docker/php/entrypoint.sh /usr/local/bin/zeus-entrypoint
RUN chmod +x /usr/local/bin/zeus-entrypoint

EXPOSE 9000

# php-fpm status endpoint (pm.status_path / ping.path in zz-zeus.conf).
# Generous start period: the first start may run composer install on a bind mount.
HEALTHCHECK --interval=10s --timeout=5s --start-period=600s --start-interval=5s --retries=3 \
    CMD SCRIPT_NAME=/ping SCRIPT_FILENAME=/ping REQUEST_METHOD=GET cgi-fcgi -bind -connect 127.0.0.1:9000 | grep -q pong || exit 1

ENTRYPOINT ["zeus-entrypoint"]
CMD ["php-fpm"]
