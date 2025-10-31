<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class AdminReportController extends Controller
{
    /**
     * Mostrar reportes con filtros.
     */
    public function index(Request $request)
    {
        $from = $request->date('from') ?: now()->startOfMonth();
        $to = $request->date('to') ?: now()->endOfMonth();
        $status = $request->input('status');

        // KPIs agregados
        $ordersQuery = DB::table('orders')
            ->whereBetween('created_at', [$from, $to]);
        if ($status) $ordersQuery->where('status', $status);

        $kpis = [
            'total_orders' => (clone $ordersQuery)->count(),
            'total_sales' => (float) (clone $ordersQuery)->sum('total'),
        ];

        // Top productos por cantidad vendida en rango
        $top = DB::table('order_items')
            ->leftJoin('products', 'order_items.product_id', '=', 'products.id')
            ->selectRaw('COALESCE(order_items.product_name, products.name) as product_label, SUM(order_items.quantity) as qty_total')
            ->whereBetween('order_items.created_at', [$from, $to])
            ->groupBy('product_label')
            ->orderByDesc('qty_total')
            ->limit(10)
            ->get();

        return view('admin.reportes', [
            'kpis' => $kpis,
            'top' => $top,
            'filters' => [ 'from' => $from, 'to' => $to, 'status' => $status ]
        ]);
    }

    /**
     * Exportar datos de órdenes en el rango y con filtros.
     */
    public function export(Request $request)
    {
        $from = $request->date('from') ?: now()->startOfMonth();
        $to = $request->date('to') ?: now()->endOfMonth();
        $status = $request->input('status');

        $query = DB::table('orders')->whereBetween('created_at', [$from, $to]);
        if ($status) $query->where('status', $status);

        $filename = 'report_ordenes_' . now()->format('Ymd_His') . '.csv';
        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID','Cliente','Estado','Total','Creado']);
            $query->orderBy('id')->chunk(500, function ($rows) use ($out) {
                foreach ($rows as $o) {
                    fputcsv($out, [
                        $o->id,
                        $o->customer_name ?? '',
                        $o->status,
                        $o->total,
                        $o->created_at,
                    ]);
                }
            });
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}

