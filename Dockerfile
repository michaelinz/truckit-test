FROM php:8.2-apache

RUN apt-get update && apt-get install -y zip unzip git \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

COPY composer.json ./
RUN composer install --no-dev --optimize-autoloader --no-interaction

COPY . .

RUN cp apache.conf /etc/apache2/sites-available/000-default.conf \
    && a2enmod rewrite

EXPOSE 80
