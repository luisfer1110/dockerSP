# Proyecto Laravel con Docker

Este repositorio contiene una aplicación Laravel (ubicada en `./app`) lista para ejecutarse con Docker y Docker Compose.

Servicios incluidos:
- `app` (PHP-FPM 8.2 + Composer) – construye el proyecto y ejecuta migraciones al iniciar.
- `nginx` – sirve la aplicación en el puerto 8080.
- `db` (MySQL 8.0) – base de datos con credenciales de desarrollo.
- `node` (opcional, desarrollo) – servidor de Vite para assets durante el desarrollo, puerto 5173.

## Requisitos
- Docker 20+
- Docker Compose v2

## Estructura
- `app/` – raíz del proyecto Laravel (artisan, routes, public, etc.)
- `docker/php/Dockerfile` – imagen base de PHP-FPM
- `docker/nginx/default.conf` – configuración de Nginx
- `docker/php/entrypoint.sh` – tareas de inicialización (composer install, key:generate, storage:link, migrate)
- `docker-compose.yml` – orquestación de servicios
- `app/.env.example` – plantilla de variables de entorno

## Variables de entorno
Se provee `app/.env.example` como plantilla. Para usarla:

```bash
cp app/.env.example app/.env
```

El `entrypoint` también intentará copiar `app/.env.example` a `app/.env` automáticamente si no existe.

Variables clave (desarrollo):
- `DB_HOST=db`
- `DB_PORT=3306`
- `DB_DATABASE=par5a`
- `DB_USERNAME=par5a`
- `DB_PASSWORD=par5a`
- `APP_URL=http://localhost:8080`

## Construir y ejecutar con Docker Compose

1) Construir imágenes:
```bash
docker compose build
```

2) Levantar servicios en segundo plano:
```bash
docker compose up -d
```

3) Ver estado de los contenedores:
```bash
docker compose ps
```

4) Acceder a la aplicación:
- Navegador: http://localhost:8080

5) Comandos útiles dentro del contenedor `app`:
```bash
docker compose exec app php artisan migrate --force
docker compose exec app php artisan db:seed --class=AdminSeeder
docker compose exec app php artisan cache:clear
docker compose exec app php artisan config:clear
```

## Alternativa: construir y ejecutar sin Compose
> Recomendado usar Compose. Solo para referencia:

```bash
# Construir imagen de PHP-FPM
docker build -t par5a-php -f docker/php/Dockerfile .

# Crear red y contenedor de MySQL
docker network create par5a-net || true
docker run -d --name par5a_db --network par5a-net -p 3307:3306 \
  -e MYSQL_ROOT_PASSWORD=root -e MYSQL_DATABASE=par5a \
  -e MYSQL_USER=par5a -e MYSQL_PASSWORD=par5a mysql:8.0

# Contenedor PHP-FPM
docker run -d --name par5a_app --network par5a-net -p 9000:9000 \
  -e DB_HOST=par5a_db -e DB_DATABASE=par5a -e DB_USERNAME=par5a -e DB_PASSWORD=par5a \
  -v ${PWD}/app:/var/www/html par5a-php

# Contenedor Nginx
docker run -d --name par5a_nginx --network par5a-net -p 8080:80 \
  -v ${PWD}/app:/var/www/html \
  -v ${PWD}/docker/nginx/default.conf:/etc/nginx/conf.d/default.conf:ro nginx:alpine
```

## Dependencias
- PHP/Laravel: se instalan automáticamente con Composer en el `entrypoint`.
- Node/Vite: el servicio `node` instala dependencias (`npm install`) y ejecuta `npm run dev -- --host` para desarrollo. En producción, genere los assets con `npm run build` y sirva los archivos estáticos (sin el servicio `node`).

## Solución de problemas comunes
- Puertos en uso: cambie `8080`, `3307` o `5173` en `docker-compose.yml` si están ocupados.
- Base de datos no disponible: el `entrypoint` espera hasta 60s al servicio `db`. Revise logs: `docker compose logs app` y `docker compose logs db`.
- Permisos en `storage` o `bootstrap/cache`: se corrigen en el `Dockerfile`. Si persiste, ejecute `docker compose exec app php artisan storage:link`.
- APP_KEY vacío: se genera automáticamente al iniciar. Si falla, ejecute `docker compose exec app php artisan key:generate`.
- Migraciones/seeders fallan: verifique las variables de DB en `app/.env` y que el contenedor `db` esté sano.

## Seguridad y archivos ignorados
- Este repo excluye `.env` y archivos ZIP grandes mediante `.gitignore` para evitar subir secretos o blobs innecesarios.
- Use `app/.env.example` como base y NO comparta credenciales reales.

## Notas y mantenimiento
- Si necesita limpiar el historial para eliminar blobs ya versionados, utilice BFG Repo-Cleaner o `git filter-repo`.
- Actualice la URL del repositorio remoto según su preferencia (`git remote -v`).

