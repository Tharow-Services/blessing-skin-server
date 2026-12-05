FROM dunglas/frankenphp:php8.4

RUN install-php-extensions gd zip mbstring pgsql imagick sqlite3 pdo_pgsql

WORKDIR /app

COPY . /app

# Install Composer dependencies (assuming composer binary is copied or installed)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Ensure storage and cache directories are writable
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache

EXPOSE 8000

CMD ["php", "artisan", "octane:frankenphp", "--host=0.0.0.0", "--port=8000", "--workers=4"]

