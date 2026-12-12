
FROM php:8.2-apache

# Installer PostgreSQL et les extensions PHP
RUN apt-get update && apt-get install -y libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql pgsql \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*

# Installer Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copier le projet
COPY . /var/www/html/

# Installer les dépendances si composer.json existe
RUN if [ -f /var/www/html/composer.json ]; then \
    cd /var/www/html && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader; \
    fi

# Configurer Apache pour Render
RUN sed -i 's/Listen 80/Listen 10000/' /etc/apache2/ports.conf \
    && sed -i 's/<VirtualHost \*:80>/<VirtualHost *:10000>/' \
    /etc/apache2/sites-available/000-default.conf \
    && sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' \
    /etc/apache2/apache2.conf

EXPOSE 10000

CMD ["apache2-foreground"]
