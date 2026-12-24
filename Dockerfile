FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev \
    && a2enmod rewrite \
    && sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \\*:80>/<VirtualHost *:10000>/' /etc/apache2/sites-available/000-default.conf \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html/

RUN mkdir -p /var/www/html/data /var/www/html/uploads \
    && touch /var/www/html/data/messages.json \
    && chown -R www-data:www-data /var/www/html/data /var/www/html/uploads \
    && chmod 755 /var/www/html/data /var/www/html/uploads \
    && chmod 644 /var/www/html/data/messages.json

EXPOSE 10000
