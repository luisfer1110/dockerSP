<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class AdminSettingController extends Controller
{
    /**
     * Mostrar formulario de configuración.
     */
    public function index()
    {
        $defaults = [
            'site_name' => 'IndustriaSP',
            'support_email' => 'soporte@industria.sp',
            'maintenance_mode' => false,
        ];
        $settings = collect($defaults)->mapWithKeys(function ($default, $key) {
            $row = Setting::where('key', $key)->first();
            return [$key => $row ? ($row->value['data'] ?? $row->value) : $default];
        })->all();

        return view('admin.settings', [
            'settings' => $settings,
        ]);
    }

    /**
     * Guardar configuración.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'site_name' => ['required','string','max:255'],
            'support_email' => ['required','email'],
            'maintenance_mode' => ['nullable','boolean'],
        ]);
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(['key' => $key], [
                'value' => ['data' => $value],
                'type' => is_bool($value) ? 'boolean' : 'string',
                'group' => 'general',
            ]);
            Cache::forget('settings:' . $key);
            Cache::put('settings:' . $key, $value, now()->addHours(6));
        }

        return redirect()->route('admin.settings.index')->with('status', 'Configuración guardada');
    }

    /**
     * Limpiar caché de configuración.
     */
    public function clearCache()
    {
        $keys = ['site_name','support_email','maintenance_mode'];
        foreach ($keys as $k) Cache::forget('settings:' . $k);
        return back()->with('status', 'Caché de configuración limpiada');
    }
}

