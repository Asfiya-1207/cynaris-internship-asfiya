FROM node:22-bookworm AS frontend

WORKDIR /app

COPY package.json ./
RUN npm install --package-lock=false

COPY . .
RUN npm run build


FROM php:8.4-apache-bookworm

RUN apt-get update && apt-get install -y \
    unzip \
    libzip-dev \
    libonig-dev \
    libsqlite3-dev \
    libxml2-dev \
    && docker-php-ext-install \
       dom \
       pdo_sqlite \
       mbstring \
       bcmath \
       exif \
       pcntl \
       zip \
    && a2enmod rewrite \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY . .
COPY --from=frontend /app/public/build ./public/build

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV DB_CONNECTION=sqlite
ENV DB_DATABASE=/var/www/html/database/database.sqlite

RUN touch database/database.sqlite \
    && composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p \
       storage/framework/cache \
       storage/framework/sessions \
       storage/framework/views \
       bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database \
    && sed -i 's|/var/www/html|/var/www/html/public|g' \
       /etc/apache2/sites-available/000-default.conf \
    && printf '\n<Directory /var/www/html/public>\nAllowOverride All\nRequire all granted\n</Directory>\n' \
       >> /etc/apache2/apache2.conf

EXPOSE 10000

CMD ["sh", "-c", "PORT=${PORT:-10000}; sed -i \"s/^Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf; sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf; php artisan config:clear && php artisan config:cache && php artisan view:cache && php artisan migrate --force && php artisan db:seed --force && apache2-foreground"]