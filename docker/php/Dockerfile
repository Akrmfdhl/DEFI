FROM php:8.3-cli-alpine

RUN apk add --no-cache git unzip libpq-dev linux-headers \
    && docker-php-ext-install pdo pdo_pgsql bcmath sockets

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
