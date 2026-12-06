FROM node:22-alpine as frontend

WORKDIR /app

RUN npm install -g corepack@latest --force && \
    corepack enable && \
    corepack prepare yarn@4.2.2 --activate

COPY package.json yarn.lock ./
RUN yarn install --frozen-lockfile

COPY postcss.config.js tsconfig.build.json tsconfig.json webpack.config.ts ./
COPY tools/*Plugin.ts ./tools/

COPY resources ./resources

RUN yarn build && \
    cp resources/assets/src/images/bg.webp public/app/ && \
    cp resources/assets/src/images/favicon.ico public/app/ && \
    rm -rf *.config.js *.config.ts tsconfig.* \
      package.json yarn.lock node_modules/ \
      resources/assets/ resources/lang resources/misc resources/misc/backgrounds/ \
      tools/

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

COPY --from=frontend /app/public ./public
COPY --from=frontend /app/resources/views/assets ./resources/views/assets


# RUN php artisan config:cache

#COPY .env.docker /app/.env

RUN touch /app/storage/install.lock

COPY Caddyfile /etc/frankenphp/Caddyfile

#RUN php artisan key:generate
# Force generate APP_KEY for build system

EXPOSE 8000
VOLUME ["/app/storage"]

ENV FRANKENPHP_CONFIG=worker\ /app/public/index.php

CMD ["php", "artisan", "octane:frankenphp", "--host=0.0.0.0", "--port=8000", "--workers=4"]

