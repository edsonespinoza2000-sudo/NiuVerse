FROM php:8.3-fpm-alpine AS base

RUN apk add --no-cache nginx supervisor mysql-client \
    libpng-dev libzip-dev oniguruma-dev nodejs npm \
    && docker-php-ext-install pdo pdo_mysql mbstring zip gd

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader \
    && npm install && npm run build \
    && php artisan config:cache

COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/start.sh /start.sh
RUN chmod +x /start.sh

EXPOSE 10000
CMD ["/start.sh"]