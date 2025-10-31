# Panel de Administración IndustriaSP

Este documento describe la estructura del panel de administración, recursos utilizados y dependencias clave.

## Estructura principal

- Rutas (`routes/web.php`):
  - `admin/` (Dashboard) – protegido por middleware `admin` y Gates.
  - `admin/products` – CRUD de productos + exportación CSV.
  - `admin/cotizaciones` – CRUD de cotizaciones.
  - `admin/users` – CRUD de usuarios (solo superadmin) + exportación CSV.
  - `admin/reportes` – Reportes y análisis con filtros y exportación CSV.
  - `admin/settings` – Configuración del sistema (solo superadmin) con cacheo.

- Controladores:
  - `AdminDashboardController` – KPIs con cacheo.
  - `AdminProductController` – filtros/búsqueda y exportar CSV.
  - `AdminQuoteController` – CRUD de cotizaciones.
  - `AdminUserController` – CRUD de usuarios con validación y export.
  - `AdminReportController` – filtros de fecha/estado, KPIs y export.
  - `AdminSettingController` – lectura/escritura de configuración con caché.

- Modelos:
  - `AdminProduct` (conexión `admin`).
  - `User` (usuarios finales).
  - `Setting` (conexión `admin`).

- Vistas Blade (carpeta `resources/views/admin`):
  - `layout.blade.php` – plantilla base, navegación Ultra Admin, alertas y validaciones.
  - `dashboard.blade.php` – métricas.
  - `products/*` – CRUD con filtros y export.
  - `users/*` – CRUD con filtros y export.
  - `reportes.blade.php` – filtros, KPIs y top productos.
  - `settings.blade.php` – formulario de configuración y limpiar caché.

## Autenticación y RBAC

- Middleware `AdminMiddleware` – fuerza sesión del guard `admin`.
- Gates en `AuthServiceProvider`:
  - `manage-users` y `manage-settings` – requieren superadmin.
  - `view-reports` – requiere admin autenticado.
- Navegación condicionada por `@can(...)` en `layout.blade.php`.

## Recursos y Plantillas

- Ultra Admin HTML (Bootstrap 4) desde `public/admin_assets/_extracted/...`.
- Scripts locales: jQuery, Popper y Bootstrap.
- CSS adicional: `public/admin_assets/assets/css/admin.css`.

## Optimización de rendimiento

- Cacheo de KPIs del dashboard con `Cache::remember` (TTL 5-10 minutos).
- Cacheo de configuración (`settings:*`).
- Uso de paginación y `chunk()` en exportaciones para reducir memoria.

## Dependencias

- Laravel 10.
- Conexión `admin` en `config/database.php`. Variables `ADMIN_DB_*` pueden usarse.

## Próximos pasos

- Añadir gráficos interactivos (Chart.js) en reportes.
- Carga diferida de componentes (import dinámico en Vite, si aplica).
- Tests de integración para RBAC y exportaciones.

