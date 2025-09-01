#!/bin/bash

set -e

# Vérifier si supla-db est accessible avant de continuer
echo "Attente de la disponibilité de la base de données..."
until mysql -h supla-db -u"supla" -p"pass" -e "SELECT 1" > /dev/null 2>&1; do
    sleep 3
done
echo "Base de données accessible."

# Installer les dépendances avec Composer
echo "Installation des dépendances Composer..."
composer install --no-interaction --optimize-autoloader

# Mettre à jour le fichier parameters.yml avec CLOUD_DOMAIN
echo "Mise à jour de parameters.yml..."
if [ -f .env ]; then
    export $(grep -v '^#' .env | xargs)
fi

sed -i "s/supla_server:.*/supla_server: ${CLOUD_DOMAIN}/g" app/config/parameters.yml

# Lancer Apache
exec apache2-foreground
