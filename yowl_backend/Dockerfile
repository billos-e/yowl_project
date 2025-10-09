# Étape 1 : choisir l’image de base PHP avec FPM
FROM php:8.2-fpm

# # Étape 2 : installer les extensions et dépendances nécessaires
# RUN apt-get update && apt-get install -y \
#     git curl zip unzip libpq-dev libonig-dev libxml2-dev libzip-dev \
#     && docker-php-ext-install pdo pdo_mysql mbstring zip exif pcntl bcmath

# # Étape 3 : installer Composer
# COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# # Étape 4 : définir le répertoire de travail
# WORKDIR /var/www/html

# # Étape 5 : copier les fichiers Laravel
# COPY . .

# # Étape 6 : installer les dépendances PHP
# RUN composer install

# # Étape 7 : donner les permissions aux dossiers nécessaires
# RUN chmod -R 777 storage bootstrap/cache

# # Étape 8 : lancer le serveur Laravel sur le port 9000
# CMD php artisan serve --host=0.0.0.0 --port=9000
# -------

# FROM php:7.4-fpm

# Copy composer.lock and composer.json into the working directory
COPY composer.lock composer.json /var/www/html/

# Set working directory
WORKDIR /var/www/html/

# Install dependencies for the operating system software
RUN apt-get update && apt-get install -y \
    build-essential \
    libpng-dev \
    zip \
    vim \
    git \
    curl

# Install extensions for php
RUN docker-php-ext-install pdo_mysql
RUN docker-php-ext-install gd

# Install composer (php package manager)
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Copy existing application directory contents to the working directory
COPY . /var/www/html

# Assign permissions of the working directory to the www-data user
RUN chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

RUN php artisan migrate

# Expose port 9000 and start php-fpm server (for FastCGI Process Manager)
EXPOSE 9000
# CMD ["php-fpm"]
# CMD php artisan serve --host=0.0.0.0 --port=9000
