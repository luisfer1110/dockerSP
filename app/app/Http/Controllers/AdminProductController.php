<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AdminProduct;
use Illuminate\Http\Request;

class AdminProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Filtros y búsqueda avanzada
        $query = AdminProduct::query();
        if ($search = $request->string('q')->trim()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }
        if (!is_null($request->input('is_active'))) {
            $query->where('is_active', (bool) $request->boolean('is_active'));
        }
        if ($min = $request->input('price_min')) {
            $query->where('price', '>=', (float) $min);
        }
        if ($max = $request->input('price_max')) {
            $query->where('price', '<=', (float) $max);
        }
        if ($category = $request->string('category')->trim()) {
            $query->where('category', $category);
        }

        $products = $query->orderByDesc('id')->paginate(20)->appends($request->query());
        return view('admin.products.index', compact('products'));
    }

    /**
     * Exportar productos a CSV según filtros actuales.
     */
    public function export(Request $request)
    {
        $query = AdminProduct::query();
        if ($search = $request->string('q')->trim()) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('slug', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }
        if (!is_null($request->input('is_active'))) {
            $query->where('is_active', (bool) $request->boolean('is_active'));
        }
        if ($min = $request->input('price_min')) {
            $query->where('price', '>=', (float) $min);
        }
        if ($max = $request->input('price_max')) {
            $query->where('price', '<=', (float) $max);
        }
        if ($category = $request->string('category')->trim()) {
            $query->where('category', $category);
        }

        $filename = 'productos_' . now()->format('Ymd_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
        ];

        return response()->streamDownload(function () use ($query) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID','Nombre','Slug','Precio','Stock','Categoría','Activo','Creado']);
            $query->orderBy('id')->chunk(500, function ($rows) use ($handle) {
                foreach ($rows as $p) {
                    fputcsv($handle, [
                        $p->id,
                        $p->name,
                        $p->slug,
                        $p->price,
                        $p->stock,
                        $p->category,
                        $p->is_active ? 'sí' : 'no',
                        optional($p->created_at)->toDateTimeString(),
                    ]);
                }
            });
            fclose($handle);
        }, $filename, $headers);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:255',
            'images' => 'nullable',
            'is_active' => 'boolean',
        ]);
        AdminProduct::create($data);
        return redirect()->route('admin.products.index')->with('status', 'Producto creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(AdminProduct $product)
    {
        return view('admin.products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdminProduct $product)
    {
        return view('admin.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdminProduct $product)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:products,slug,' . $product->id,
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category' => 'nullable|string|max:255',
            'images' => 'nullable',
            'is_active' => 'boolean',
        ]);
        $product->update($data);
        return redirect()->route('admin.products.index')->with('status', 'Producto actualizado');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdminProduct $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('status', 'Producto eliminado');
    }
}
