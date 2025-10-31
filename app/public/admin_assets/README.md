# Panel de Administración IndustriaSP

Este módulo utiliza la plantilla Ultra Admin (Bootstrap 3) incluida en `admin.zip` y ha sido integrado como páginas estáticas dentro de `app/public/admin` para su despliegue rápido.

## Estructura

```
app/public/admin/
├── index.html                 # Dashboard con métricas (sparklines)
├── users.html                 # Gestión de usuarios (tabla con búsqueda)
├── settings.html              # Configuración del sistema (formulario)
├── activity.html              # Registros de actividad (timeline)
├── assets/
│   ├── css/admin.css          # Overrides de estilo y tema de color
│   └── js/admin.js            # Navegación activa, métricas y utilidades
└── ultra-admin-barebone/      # Assets originales de la plantilla
    └── ultra-admin-barebone-BS3-4.4/
        └── assets/...         # CSS/JS/Plugins/Imágenes
```

## Cómo probar

1. Iniciar el servidor de Laravel `php artisan serve` (ya iniciado en entorno de desarrollo).
2. Abrir `http://127.0.0.1:8000/admin/index.html`.

## Personalización

- Colores y pequeños ajustes de UI se realizan en `assets/css/admin.css`.
- Comportamiento del panel (estado activo del menú, inicialización de métricas, etc.) está en `assets/js/admin.js`.
- Para añadir nuevas secciones, duplique una de las páginas y actualice el menú lateral.

## Rendimiento

- Los scripts se cargan al final del documento para priorizar el render.
- Se usan los assets locales de Ultra Admin para evitar dependencias externas.
- Puede habilitar minificación adicional si se requiere para producción.

## Nota

Estas páginas son estáticas (demo). Para enlazarlas con el backend de Laravel, conviértalas en vistas Blade y agregue controladores/rutas según corresponda.

