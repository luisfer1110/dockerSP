<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Auth;
use App\Models\Admin;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        //
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Gates de acceso basado en roles para el panel admin
        Gate::define('manage-users', function ($user = null) {
            // Solo superadministradores del guard admin pueden gestionar usuarios
            $admin = Auth::guard('admin')->user();
            return $admin instanceof Admin && $admin->is_superadmin === true;
        });

        Gate::define('manage-settings', function ($user = null) {
            $admin = Auth::guard('admin')->user();
            return $admin instanceof Admin && $admin->is_superadmin === true;
        });

        Gate::define('view-reports', function ($user = null) {
            // Todos los admins logueados pueden ver reportes; puedes afinar por rol si se añade más detalle
            return Auth::guard('admin')->check();
        });
    }
}
