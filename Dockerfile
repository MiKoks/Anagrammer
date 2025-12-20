FROM php:8.2-fpm

# system dependencies
RUN apt-get update \
    && apt-get install -y git unzip curl libonig-dev \
    && rm -rf /var/lib/apt/lists/*

# PHP extensions
RUN docker-php-ext-install pdo pdo_mysql mysqli mbstring

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Copy app
COPY . /var/www

# Create Laravel cache dirs and make writable BEFORE composer install scripts run
RUN mkdir -p /var/www/storage \
    /var/www/bootstrap/cache \
 && chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache \
 && chmod -R 775 /var/www/storage /var/www/bootstrap/cache

# Install dependencies (will run package:discover)
RUN composer install --no-dev --optimize-autoloader --no-interaction
