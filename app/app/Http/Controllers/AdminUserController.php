<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    /**
     * Listado de usuarios con filtros y búsqueda avanzada.
     */
    public function index(Request $request)
    {
        $query = User::query();
        if ($s = $request->string('q')->trim()) {
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }
        if (!is_null($request->input('is_admin'))) {
            $query->where('is_admin', (bool) $request->boolean('is_admin'));
        }
        $users = $query->orderByDesc('id')->paginate(20)->appends($request->query());
        return view('admin.users.index', compact('users'));
    }

    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * Guardar un nuevo usuario.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:6','confirmed'],
            'is_admin' => ['nullable','boolean'],
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['is_admin'] = (bool)($data['is_admin'] ?? false);
        User::create($data);
        return redirect()->route('admin.users.index')->with('status', 'Usuario creado correctamente');
    }

    /**
     * Editar usuario.
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Actualizar usuario.
     */
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email,' . $user->id],
            'password' => ['nullable','string','min:6','confirmed'],
            'is_admin' => ['nullable','boolean'],
        ]);
        if (!empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $data['is_admin'] = (bool)($data['is_admin'] ?? $user->is_admin);
        $user->update($data);
        return redirect()->route('admin.users.index')->with('status', 'Usuario actualizado');
    }

    /**
     * Eliminar usuario.
     */
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('status', 'Usuario eliminado');
    }

    /**
     * Exportar usuarios a CSV según filtros actuales.
     */
    public function export(Request $request)
    {
        $query = User::query();
        if ($s = $request->string('q')->trim()) {
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%{$s}%")
                  ->orWhere('email', 'like', "%{$s}%");
            });
        }
        if (!is_null($request->input('is_admin'))) {
            $query->where('is_admin', (bool) $request->boolean('is_admin'));
        }

        $filename = 'usuarios_' . now()->format('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID','Nombre','Email','Administrador','Creado']);
            $query->orderBy('id')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $u) {
                    fputcsv($out, [
                        $u->id,
                        $u->name,
                        $u->email,
                        $u->is_admin ? 'sí' : 'no',
                        optional($u->created_at)->toDateTimeString(),
                    ]);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}

