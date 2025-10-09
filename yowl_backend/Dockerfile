# Étape 1 : choisir l’image de base PHP avec FPM
FROM php:8.2-fpm

# Étape 2 : installer les extensions et dépendances nécessaires
RUN apt-get update && apt-get install -y \
    git curl zip unzip libpq-dev libonig-dev libxml2-dev libzip-dev \
    && docker-php-ext-install pdo pdo_mysql mbstring zip exif pcntl bcmath

# Étape 3 : installer Composer
COPY --from=composer:2.7 /usr/bin/composer /usr/bin/composer

# Étape 4 : définir le répertoire de travail
WORKDIR /var/www/html

# Étape 5 : copier les fichiers Laravel
COPY . .

# Étape 6 : installer les dépendances PHP
RUN composer install

# Étape 7 : donner les permissions aux dossiers nécessaires
RUN chmod -R 777 storage bootstrap/cache

# Étape 8 : lancer le serveur Laravel sur le port 9000
CMD php artisan serve --host=0.0.0.0 --port=9000
