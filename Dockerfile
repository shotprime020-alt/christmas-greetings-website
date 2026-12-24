FROM php:8.2-apache

RUN apt-get update && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install mbstring \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html
COPY . /var/www/html/

RUN chown -R www-data:www-data /var/www/html/data /var/www/html/uploads \
    && find /var/www/html/data /var/www/html/uploads -type d -exec chmod 755 {} \; \
    && find /var/www/html/data /var/www/html/uploads -type f -exec chmod 644 {} \;

EXPOSE 80
