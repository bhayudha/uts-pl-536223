FROM php:8.4.28-cli-alpine3.24 AS builder

RUN apk add --no-cache git unzip zip libzip-dev \
    && docker-php-ext-install zip pdo_mysql

COPY --from=composer:2.8.6 /usr/bin/composer /usr/bin/composer

WORKDIR /app

# Salin file composer terlebih dahulu agar layer cache bekerja
COPY composer.json composer.lock ./
RUN composer install --no-scripts --no-autoloader --no-dev --prefer-dist

COPY . .

RUN composer dump-autoload --optimize \
    && rm -rf tests .env

FROM php:8.4.28-cli-alpine3.24

RUN apk upgrade --no-cache \
    && apk add --no-cache libzip-dev \
    && docker-php-ext-install zip pdo_mysql \
    && addgroup -g 1001 -S laravel \
    && adduser -u 1001 -S laravel -G laravel

WORKDIR /app

COPY --from=builder --chown=laravel:laravel /app /app

RUN mkdir -p /app/storage/framework/cache /app/storage/framework/sessions /app/storage/framework/views /app/storage/logs /app/bootstrap/cache \
    && chown -R laravel:laravel /app/storage /app/bootstrap/cache \
    && chmod -R 775 /app/storage /app/bootstrap/cache

USER laravel

EXPOSE 8000

CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
