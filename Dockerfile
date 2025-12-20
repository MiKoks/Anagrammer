FROM php:8.2-fpm

# System deps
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

# Install PHP deps
RUN composer install --no-dev --optimize-autoloader

# (Optional but nice)
RUN php artisan config:clear || true
