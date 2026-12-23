FROM php:8.2-fpm

# Match the host user so files written to the bind mount stay editable on the host
ARG UID=1000
ARG GID=1000

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libicu-dev libzip-dev \
    && docker-php-ext-install -j"$(nproc)" intl pdo pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN groupmod -o -g ${GID} www-data \
    && usermod -o -u ${UID} -g ${GID} www-data \
    && chown -R www-data:www-data /var/www

WORKDIR /var/www/html

USER www-data

EXPOSE 9000
CMD ["php-fpm"]
