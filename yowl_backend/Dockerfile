# Étape 1 : build des dépendances PHP avec Composer
FROM composer:2 AS vendor
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist --optimize-autoloader

# Étape 2 : build Laravel (production)
FROM php:8.3-fpm

# Installer dépendances système
RUN apt-get update && apt-get install -y \
    git unzip zip libpng-dev libjpeg-dev libfreetype6-dev \
    libzip-dev libicu-dev libonig5 \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd pdo pdo_mysql intl zip opcache bcmath

# Copier le code Laravel
WORKDIR /var/www
COPY . /var/www

# Copier les dépendances Composer depuis l’étape précédente
COPY --from=vendor /app/vendor /var/www/vendor

# Copier le script d’entrée
COPY ./entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

# Donner les bons droits d’accès
RUN chown -R www-data:www-data /var/www/storage /var/www/bootstrap/cache

EXPOSE 9000

ENTRYPOINT ["/usr/local/bin/entrypoint.sh"]
CMD ["php-fpm"]
