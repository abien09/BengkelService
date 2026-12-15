FROM php:8.4-cli

RUN apt-get update && apt-get install -y \
    git curl zip unzip libpng-dev libonig-dev libxml2-dev libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN rm -rf public/storage \
    && mkdir -p storage/app/public storage/framework/{sessions,views,cache} storage/logs bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && ln -s /app/storage/app/public /app/public/storage

EXPOSE 8080

CMD php artisan config:clear && php artisan route:clear && php artisan view:clear && cd public && php -S 0.0.0.0:${PORT:-8080} /app/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
