#!/bin/bash

# Crear directorios necesarios de storage
mkdir -p storage/framework/{sessions,views,cache}
chmod -R 775 storage/framework

# Si Composer no está instalado, saltamos la instalación
if command -v composer &> /dev/null; then
    composer install --no-dev --optimize-autoloader
else
    echo "Composer not found, skipping..."
fi

# Migrar base de datos
php artisan migrate --force

# Cachear configuración, rutas y vistas
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Enlace simbólico de storage
php artisan storage:link