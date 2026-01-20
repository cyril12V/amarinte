#!/bin/bash
# Script de déploiement pour Amarinte en production

echo "🚀 Déploiement d'Amarinte en production..."

# 1. Mise à jour du code
echo "📥 Récupération du code..."
git pull origin main

# 2. Installation des dépendances
echo "📦 Installation des dépendances..."
composer install --no-dev --optimize-autoloader

# 3. Configuration de l'environnement
echo "⚙️ Configuration de l'environnement..."
cp .env.production .env

# 4. Génération de la clé d'application
echo "🔑 Génération de la clé d'application..."
php artisan key:generate --force

# 5. Migration de la base de données
echo "🗄️ Migration de la base de données..."
php artisan migrate --force

# 6. Optimisation pour la production
echo "⚡ Optimisation pour la production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 7. Publication des assets Filament
echo "🎨 Publication des assets Filament..."
php artisan filament:assets

# 8. Optimisation du stockage
echo "🔗 Création du lien de stockage..."
php artisan storage:link

# 9. Mise en cache des permissions
echo "🛡️ Optimisation des permissions..."
php artisan optimize

# 10. Redémarrage des services (si nécessaire)
echo "🔄 Redémarrage des services..."
# sudo systemctl reload nginx
# sudo systemctl restart php8.2-fpm

echo "✅ Déploiement terminé avec succès!"
echo "🌐 Votre site est maintenant accessible sur votre domaine"
echo "🔐 Admin panel: https://votre-domaine.com/admin"
