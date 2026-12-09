FROM ghcr.io/rapira-rs/rapira:0.10.0-php8.5
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
WORKDIR /app
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN apt-get update && apt-get install -y --no-install-recommends unzip git \
    && rm -rf /var/lib/apt/lists/*
RUN docker-php-ext-install pdo_mysql
COPY composer.json composer.lock ./
RUN composer install --no-interaction --prefer-dist --no-progress --optimize-autoloader
COPY . .
RUN composer dump-autoload --optimize --no-interaction \
    && mkdir -p var/templates_c var/cache storage/smarty/compile storage/smarty/cache \
    && chown -R www-data:www-data var storage/smarty
USER www-data
EXPOSE 8000
ENTRYPOINT ["rapira"]
CMD ["serve", "/app/rapira.toml"]
