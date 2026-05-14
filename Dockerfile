# Stage 1: Composer binary
FROM composer:2 AS composer

# Stage 2: App (php-fpm)
FROM php:8.4-fpm-alpine

ARG UID=1000
ARG GID=1000

# System deps required by PHP extensions
RUN apk add --no-cache \
    git \
    unzip \
    icu-dev \
    libzip-dev \
    oniguruma-dev

# PHP extensions
RUN docker-php-ext-install \
    pdo_mysql \
    mbstring \
    bcmath \
    intl \
    zip \
    opcache

# Composer from stage 1
COPY --from=composer /usr/bin/composer /usr/bin/composer

# Recreate www-data with host UID/GID so volume files aren't owned by root
RUN deluser www-data 2>/dev/null; \
    delgroup www-data 2>/dev/null; \
    addgroup -g ${GID} www-data && \
    adduser -u ${UID} -G www-data -s /bin/sh -D www-data

WORKDIR /var/www/html

USER www-data
