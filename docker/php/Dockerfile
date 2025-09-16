# syntax=docker/dockerfile:1.4

FROM php:8.2-fpm-alpine AS app_php

# Install system dependencies
RUN apk add --no-cache \
    acl \
    fcgi \
    file \
    gettext \
    git \
    postgresql-dev \
    bash

# Install PHP extensions
RUN set -eux; \
    apk add --no-cache --virtual .build-deps \
    $PHPIZE_DEPS \
    linux-headers; \
    docker-php-ext-install -j$(nproc) \
    intl \
    pdo_pgsql \
    opcache; \
    pecl install redis; \
    docker-php-ext-enable redis; \
    apk del .build-deps

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/api

# Copy PHP configuration
COPY php.ini /usr/local/etc/php/conf.d/docker-php-config.ini

# Set permissions
RUN set -eux; \
    mkdir -p var/cache var/log; \
    chmod -R 777 var