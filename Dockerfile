FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends \
    ca-certificates curl git unzip libpng-dev libjpeg62-turbo-dev libfreetype6-dev libzip-dev libxml2-dev libonig-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install -j$(nproc) pdo_mysql mbstring xml zip gd bcmath \
    && curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y --no-install-recommends nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN a2enmod rewrite \
    && sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

WORKDIR /var/www/html
COPY . .

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && if [ -f package.json ]; then npm install && npm run build && rm -rf node_modules; fi \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

CMD bash -c 'PORT_TO_USE="${PORT:-80}"; sed -ri -e "s/Listen 80/Listen ${PORT_TO_USE}/g" /etc/apache2/ports.conf; sed -ri -e "s/<VirtualHost \:80>/<VirtualHost \:${PORT_TO_USE}>/g" /etc/apache2/sites-available/000-default.conf; php artisan config:clear; php artisan migrate --force || true; exec apache2-foreground'
