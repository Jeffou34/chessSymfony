FROM php:8.3-fpm

# Installer dépendances utiles
RUN apt-get update && apt-get install -y \
    git unzip libicu-dev libpq-dev libzip-dev zip curl \
    && docker-php-ext-install pdo pdo_mysql intl zip opcache \
    && docker-php-ext-configure intl

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html