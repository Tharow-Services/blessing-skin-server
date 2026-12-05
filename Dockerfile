FROM dunglas/frankenphp:php8.4

RUN install-php-extensions gd zip pgsql imagick pdo_pgsql pcntl

WORKDIR /app

COPY . /app

# Install Composer dependencies (assuming composer binary is copied or installed)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Ensure storage and cache directories are writable
RUN chown -R www-data:www-data /app/storage /app/bootstrap/cache

RUN php artisan route:cache \
    && php artisan view:cache

RUN yarn build && \
    cp resources/assets/src/images/bg.webp public/app/ && \
    cp resources/assets/src/images/favicon.ico public/app/ && \
    rm -rf *.config.js *.config.ts tsconfig.* \
      package.json yarn.lock node_modules/ \
      resources/assets/ resources/lang resources/misc resources/misc/backgrounds/ \
      tools/

# RUN php artisan config:cache

COPY .env /app/.env

RUN touch /app/storage/install.lock

RUN php artisan key:generate

EXPOSE 8000
VOLUME ["/app/storage"]

ENV FRANKENPHP_CONFIG=worker\ /app/public/index.php

CMD ["php", "artisan", "octane:frankenphp", "--host=0.0.0.0", "--port=8000", "--workers=4"]

