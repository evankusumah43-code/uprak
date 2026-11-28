# Written by blitz.cloud for this project. It is yours now: blitz.cloud
# builds from it as it is, and you can change it like any other file.
FROM php:8.4-cli AS app
COPY --from=mlocati/php-extension-installer:2.12 /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions bcmath exif gd intl opcache pcntl pdo_mysql pdo_pgsql redis zip
RUN apt-get update && apt-get install -y --no-install-recommends git unzip && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2.9 /usr/bin/composer /usr/local/bin/composer
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" && printf 'variables_order = "EGPCS"\n' > "$PHP_INI_DIR/conf.d/zz-env.ini"
ENV COMPOSER_HOME=/tmp/composer
WORKDIR /app
RUN chown 1000:1000 /app
USER 1000:1000
COPY --chown=1000:1000 . .
RUN mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database && touch database/database.sqlite
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader
RUN php artisan storage:link

FROM node:22-bookworm-slim AS assets
WORKDIR /app
RUN chown node:node /app
USER node
COPY --chown=node:node . .
COPY --from=app --chown=node:node /app/vendor ./vendor
RUN npm ci
RUN npm run build

FROM app
COPY --from=assets --chown=1000:1000 /app/public/build ./public/build
ENV PORT=8080 PHP_CLI_SERVER_WORKERS=4 LOG_CHANNEL=stderr
EXPOSE 8080
CMD ["sh", "-c", "php artisan migrate --force --no-interaction || echo 'The database migrations did not run.' >&2; cd public && exec php -S 0.0.0.0:${PORT:-8080} /app/vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php"]
