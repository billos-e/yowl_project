#!/bin/bash
set -e

echo "🔧 Exécution du script d'initialisation Laravel..."

# CRITIQUE: Nettoyer TOUS les caches Laravel d'abord
echo "🧹 Nettoyage des caches..."
rm -rf /var/www/bootstrap/cache/*.php 2>/dev/null || true
php artisan config:clear 2>/dev/null || true
php artisan cache:clear 2>/dev/null || true

# Attendre que MySQL soit prêt
echo "⏳ Attente de MySQL..."
max_attempts=30
attempt=0

while [ $attempt -lt $max_attempts ]; do
    if php -r "
        try {
            new PDO(
                'mysql:host=${DB_HOST};port=${DB_PORT};dbname=${DB_DATABASE}',
                '${DB_USERNAME}',
                '${DB_PASSWORD}',
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );
            exit(0);
        } catch (PDOException \$e) {
            exit(1);
        }
    " 2>/dev/null; then
        echo "✅ MySQL est prêt et accessible !"
        break
    fi

    attempt=$((attempt + 1))
    if [ $attempt -eq $max_attempts ]; then
        echo "❌ Timeout: Impossible de se connecter à MySQL"
        exit 1
    fi
    echo "Tentative $attempt/$max_attempts..."
    sleep 2
done

# Petite pause pour s'assurer que MySQL est stable
sleep 2

# Afficher la configuration pour debug
echo "📋 Configuration de la base de données:"
echo "  Host: ${DB_HOST}"
echo "  Database: ${DB_DATABASE}"
echo "  User: ${DB_USERNAME}"

# Exécuter les migrations
echo "🗄️ Exécution des migrations..."
php artisan migrate --force 2>&1 || {
    echo "⚠️ Erreur lors de l'exécution des migrations"
    echo "Détails de la configuration Laravel:"
    php artisan config:show database.connections.mysql 2>&1 || true
    exit 1
}

echo "✅ Migrations exécutées avec succès !"

# NE PAS cacher la configuration en production si vous utilisez des variables d'environnement
# Commenté pour éviter les problèmes
# php artisan config:cache
# php artisan route:cache

echo "✅ Initialisation terminée. Lancement de PHP-FPM..."
exec "$@"
