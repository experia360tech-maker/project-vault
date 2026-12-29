FROM php:8.4-apache-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends \
        libssl-dev pkg-config unzip util-linux \
    && pecl install mongodb-1.21.16 \
    && docker-php-ext-enable mongodb \
    && a2enmod rewrite \
    && sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf \
    && printf 'SetEnv HTTPS on\n<Directory /var/www/html/public>\nAllowOverride All\n</Directory>\n' > /etc/apache2/conf-enabled/vault.conf \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /var/www/html
COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-scripts --no-autoloader
COPY . .
RUN mkdir -p bootstrap/cache storage/app/private storage/framework/cache/data \
        storage/framework/sessions storage/framework/views storage/logs database \
    && composer dump-autoload --no-dev --optimize --no-scripts \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 10000
CMD ["bash", "start-render"]
