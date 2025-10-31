<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\QuoteController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminQuoteController;
use App\Http\Controllers\Admin\Auth\AdminLoginController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::view('/', 'pagina_web.home')->name('home');

// Páginas informativas derivadas del Home 2
Route::view('/testimonios', 'pagina_web.testimonios')->name('testimonios');
Route::view('/equipo', 'pagina_web.equipo')->name('equipo');

// Blog
Route::get('/blog', [\App\Http\Controllers\BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [\App\Http\Controllers\BlogController::class, 'show'])->name('blog.show');

// Página de acceso (placeholder) para evitar el error "Route [login] not defined".
// Nota: Esto solo crea la ruta y la vista; para autenticación real
// es recomendable instalar un stack como Laravel Breeze o Jetstream.
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Catálogo
Route::get('/productos', [ProductController::class, 'index'])->name('productos.index');
Route::get('/productos/{product}', [ProductController::class, 'show'])->name('productos.show');

// Cotización
Route::get('/cotizacion', [QuoteController::class, 'create'])->name('cotizacion.form');
Route::post('/cotizacion', [QuoteController::class, 'store'])->name('cotizacion.store');

// Carrito
Route::get('/carrito', [CartController::class, 'index'])->name('carrito.index');
Route::post('/carrito/agregar/{product}', [CartController::class, 'add'])->name('carrito.add');
Route::post('/carrito/eliminar/{item}', [CartController::class, 'remove'])->name('carrito.remove');

// Contacto
Route::post('/contacto', [\App\Http\Controllers\ContactController::class, 'submit'])->name('contact.submit');

// Rutas de autenticación de admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'show'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'store'])->name('login.store');
    Route::post('/logout', [AdminLoginController::class, 'destroy'])->name('logout');
});

// Admin - protegido por guard exclusivo
Route::middleware(['web', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard principal convertido a Blade con KPIs reales
    Route::get('/', [AdminDashboardController::class, 'index'])->name('index');

    // Productos (CRUD) - usar slug en inglés para evitar 404s, con redirección desde español
    Route::resource('/products', AdminProductController::class)->names('products');
    Route::get('/products/export/csv', [AdminProductController::class, 'export'])->name('products.export');
    Route::redirect('/productos', '/products');

    // Cotizaciones (CRUD)
    Route::resource('/cotizaciones', AdminQuoteController::class)->names('cotizaciones');
    
    // Gestión de usuarios (solo superadmin)
    Route::middleware('can:manage-users')->group(function () {
        Route::resource('/users', \App\Http\Controllers\AdminUserController::class)->names('users');
        Route::get('/users/export/csv', [\App\Http\Controllers\AdminUserController::class, 'export'])->name('users.export');
    });
    Route::view('/pedidos', 'admin.pedidos')->name('pedidos');
    Route::view('/clientes', 'admin.clientes')->name('clientes');
    Route::view('/inventario', 'admin.inventario')->name('inventario');
    // Reportes y análisis (acceso para admins)
    Route::middleware('can:view-reports')->group(function () {
        Route::get('/reportes', [\App\Http\Controllers\AdminReportController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/export/csv', [\App\Http\Controllers\AdminReportController::class, 'export'])->name('reportes.export');
    });
    
    // Configuración del sistema (solo superadmin)
    Route::middleware('can:manage-settings')->group(function () {
        Route::get('/settings', [\App\Http\Controllers\AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [\App\Http\Controllers\AdminSettingController::class, 'store'])->name('settings.store');
        Route::post('/settings/clear-cache', [\App\Http\Controllers\AdminSettingController::class, 'clearCache'])->name('settings.clear');
    });
    Route::view('/activity', 'admin.activity')->name('activity');
});
