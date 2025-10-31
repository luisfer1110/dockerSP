<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Usar el guard 'admin' para validar sesión exclusiva del panel
        $admin = auth('admin')->user();
        if (!$admin) {
            return redirect()->route('admin.login');
        }
        return $next($request);
    }
}
