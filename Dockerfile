FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install mbstring \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html/

RUN mkdir -p /var/www/html/data /var/www/html/uploads \
    && touch /var/www/html/data/messages.json \
    && chown -R www-data:www-data /var/www/html/data /var/www/html/uploads \
    && chmod 755 /var/www/html/data /var/www/html/uploads \
    && chmod 644 /var/www/html/data/messages.json

EXPOSE 80
