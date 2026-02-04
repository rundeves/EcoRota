FROM php:8.3-fpm-alpine

# dependências
RUN apk add --no-cache \
  nginx \
  supervisor \
  bash \
  icu-dev \
  oniguruma-dev \
  libzip-dev \
  zip \
  unzip \
  git \
  mysql-client

# extensões PHP para Laravel + MySQL
RUN docker-php-ext-install pdo pdo_mysql mbstring intl zip opcache

# composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# código
COPY . .

# permissões
RUN mkdir -p storage bootstrap/cache \
 && chown -R www-data:www-data storage bootstrap/cache

# instala dependências
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Nginx config
COPY docker/nginx.conf /etc/nginx/http.d/default.conf

# Supervisor config (nginx + php-fpm)
COPY docker/supervisord.conf /etc/supervisord.conf

# Script de arranque (migrate/cache)
COPY docker/start.sh /start.sh
RUN chmod +x /start.sh

EXPOSE 80
CMD ["/start.sh"]
