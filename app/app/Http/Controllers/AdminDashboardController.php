<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Quote;
use App\Models\Product;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Setting;

class AdminDashboardController extends Controller
{
    /**
     * Mostrar dashboard con KPIs reales.
     */
    public function index(Request $request)
    {
        // Métricas básicas
        $ventasHoy = Cache::remember('dashboard:ventas_hoy', now()->addMinutes(5), function () {
            return (float) Order::whereDate('created_at', now()->toDateString())->sum('total');
        });
        // Definimos "abiertos" como pedidos con estado 'pending' (acorde al esquema y uso actual)
        $pedidosAbiertos = Cache::remember('dashboard:pedidos_abiertos', now()->addMinutes(5), fn() => (int) Order::where('status', 'pending')->count());
        $cotizacionesPendientes = Cache::remember('dashboard:cotizaciones_pendientes', now()->addMinutes(5), fn() => (int) Quote::where('status', 'pending')->count());
        $productosActivos = Cache::remember('dashboard:productos_activos', now()->addMinutes(10), fn() => (int) Product::where('is_active', true)->count());
        $alertasStock = Cache::remember('dashboard:alertas_stock', now()->addMinutes(10), fn() => (int) Product::where('stock', '<', 5)->count());

        // Ventas del mes
        $ventasMes = Cache::remember('dashboard:ventas_mes_' . now()->format('Ym'), now()->addMinutes(10), function () {
            return (float) Order::whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('total');
        });

        // Top 5 productos por ventas (si existen items)
        // Si product_name no existe o está NULL, utilizar el nombre del producto por join
        $topProductos = Cache::remember('dashboard:top_productos', now()->addMinutes(10), function () {
            return DB::table('order_items')
                ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
                ->selectRaw('COALESCE(order_items.product_name, products.name) as product_label, SUM(order_items.quantity) as qty_total')
                ->groupBy('product_label')
                ->orderByDesc('qty_total')
                ->limit(5)
                ->get();
        });

        // ETA por defecto para reposición (en días). Si existe configuración, úsala; si no, fallback.
        $defaultEtaDays = 7;
        try {
            $setting = class_exists(Setting::class)
                ? Setting::where('key', 'inventory:lead_time_days')->first()
                : null;
            if ($setting && is_array($setting->value) && isset($setting->value['days'])) {
                $defaultEtaDays = (int) $setting->value['days'] ?: $defaultEtaDays;
            }
        } catch (\Throwable $e) {
            // Mantener fallback silencioso
        }

        // Productos con cotización pendiente (agrupados por producto)
        $pendingQuoteProducts = Cache::remember('dashboard:pending_quote_products', now()->addMinutes(5), function () use ($defaultEtaDays) {
            // Si no existe la tabla, devolvemos colección vacía
            if (!Schema::hasTable('quote_items')) {
                return collect();
            }

            // Detectar columnas disponibles de forma segura
            $hasProductId   = Schema::hasColumn('quote_items', 'product_id');
            $hasProductName = Schema::hasColumn('quote_items', 'product_name');
            $qtyColumn      = Schema::hasColumn('quote_items', 'quantity') ? 'quantity'
                                : (Schema::hasColumn('quote_items', 'qty') ? 'qty' : null);

            if ($qtyColumn === null) {
                // Sin columna de cantidad, no podemos agrupar
                return collect();
            }

            $query = DB::table('quote_items')
                ->join('quotes', 'quote_items.quote_id', '=', 'quotes.id')
                ->where('quotes.status', 'pending');

            // Join con products solo si tenemos product_id
            if ($hasProductId) {
                $query->leftJoin('products', 'quote_items.product_id', '=', 'products.id');
            }

            // Construir label seguro
            if ($hasProductName && $hasProductId) {
                $labelExpr = 'COALESCE(products.name, quote_items.product_name)';
            } elseif ($hasProductName) {
                $labelExpr = 'quote_items.product_name';
            } elseif ($hasProductId) {
                // Fallback a ID si no hay nombre en quote_items (usar comillas simples en SQL)
                $labelExpr = "COALESCE(products.name, CONCAT('ID ', quote_items.product_id))";
            } else {
                $labelExpr = '"Producto"';
            }

            // Stock disponible solo si existe products join; usar agregación para cumplir ONLY_FULL_GROUP_BY
            $stockExpr = $hasProductId ? 'COALESCE(MIN(products.stock), 0)' : '0';

            $rows = $query
                ->selectRaw($labelExpr . ' as product_label')
                ->selectRaw('SUM(quote_items.' . $qtyColumn . ') as qty_requested')
                ->selectRaw($stockExpr . ' as stock_available')
                ->groupBy('product_label')
                ->orderByDesc('qty_requested')
                ->limit(8)
                ->get();

            return $rows->map(function ($row) use ($defaultEtaDays) {
                $level = $row->stock_available <= 0 ? 'sin stock' : ($row->stock_available < 5 ? 'bajo' : 'suficiente');
                return (object) [
                    'product_label'   => $row->product_label,
                    'qty_requested'   => (int) $row->qty_requested,
                    'stock_available' => (int) $row->stock_available,
                    'level'           => $level,
                    'eta_days'        => $defaultEtaDays,
                ];
            });
        });

        // Productos con stock bajo (umbral 5)
        $lowStockProducts = Cache::remember('dashboard:low_stock_products', now()->addMinutes(5), function () use ($defaultEtaDays) {
            return Product::where('is_active', true)
                ->where('stock', '<', 5)
                ->orderBy('stock')
                ->limit(8)
                ->get(['name', 'stock'])
                ->map(function ($p) use ($defaultEtaDays) {
                    $level = $p->stock <= 1 ? 'crítico' : 'bajo';
                    return (object) [
                        'product_label'   => $p->name,
                        'stock_available' => (int) $p->stock,
                        'level'           => $level,
                        'eta_days'        => $defaultEtaDays,
                    ];
                });
        });

        return view('admin.dashboard', [
            'title' => 'IndustriaSP | Admin',
            'ventasHoy' => $ventasHoy,
            'pedidosAbiertos' => $pedidosAbiertos,
            'cotizacionesPendientes' => $cotizacionesPendientes,
            'productosActivos' => $productosActivos,
            'alertasStock' => $alertasStock,
            'ventasMes' => $ventasMes,
            'topProductos' => $topProductos,
            'pendingQuoteProducts' => $pendingQuoteProducts,
            'lowStockProducts' => $lowStockProducts,
        ]);
    }
}
