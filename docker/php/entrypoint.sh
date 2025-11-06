#!/usr/bin/env sh
set -e

# Espera opcional a la base de datos
if [ -n "$DB_HOST" ]; then
  echo "[entrypoint] Esperando a la base de datos en $DB_HOST:$DB_PORT..."
  i=0
  until nc -z "$DB_HOST" "${DB_PORT:-3306}" || [ $i -ge 60 ]; do
    i=$((i+1))
    sleep 1
  done
fi

# Copiar .env si existe plantilla (solo primera vez)
if [ ! -f "/var/www/html/.env" ]; then
  if [ -f "/var/www/html/.env.docker" ]; then
    cp /var/www/html/.env.docker /var/www/html/.env
  elif [ -f "/var/www/html/.env.example" ]; then
    cp /var/www/html/.env.example /var/www/html/.env
  fi
fi

# Instalar dependencias de PHP si faltan (vendor)
if [ ! -f "/var/www/html/vendor/autoload.php" ]; then
  echo "[entrypoint] Ejecutando composer install..."
  composer install --no-interaction --prefer-dist || true
fi

# Generar key si no existe
if ! grep -q "APP_KEY=" /var/www/html/.env || [ -z "$(grep -E '^APP_KEY=' /var/www/html/.env | cut -d= -f2)" ]; then
  php artisan key:generate || true
fi

# Crear symlink de storage para servir imágenes si no existe
if [ ! -L "/var/www/html/public/storage" ]; then
  php artisan storage:link || true
fi

# Ejecutar migraciones si DB está disponible
php artisan migrate --force || true

exec "$@"
