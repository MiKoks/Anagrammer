FROM php:8.2-fpm

#system dependencies
RUN apt-get update \
    && apt-get install -y git unzip curl libonig-dev \
    && rm -rf /var/lib/apt/lists/*

#PHP extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli mbstring

#Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www
