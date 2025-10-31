<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Índices para acelerar consultas frecuentes
        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'is_active')) {
                // Evitar fallo si la columna aún no existe por algún entorno
                return;
            }
            $hasIsActiveIndex = DB::select("SHOW INDEX FROM products WHERE Key_name = 'products_is_active_index'");
            if (count($hasIsActiveIndex) === 0) {
                $table->index('is_active');
            }
            $hasStockIndex = DB::select("SHOW INDEX FROM products WHERE Key_name = 'products_stock_index'");
            if (count($hasStockIndex) === 0 && Schema::hasColumn('products','stock')) {
                $table->index('stock');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'created_at')) {
                $hasCreatedIndex = DB::select("SHOW INDEX FROM orders WHERE Key_name = 'orders_created_at_index'");
                if (count($hasCreatedIndex) === 0) {
                    $table->index('created_at');
                }
            }
            if (Schema::hasColumn('orders', 'status')) {
                $hasStatusIndex = DB::select("SHOW INDEX FROM orders WHERE Key_name = 'orders_status_index'");
                if (count($hasStatusIndex) === 0) {
                    $table->index('status');
                }
            }
        });

        Schema::table('quotes', function (Blueprint $table) {
            if (Schema::hasColumn('quotes', 'created_at')) {
                $hasCreatedIndex = DB::select("SHOW INDEX FROM quotes WHERE Key_name = 'quotes_created_at_index'");
                if (count($hasCreatedIndex) === 0) {
                    $table->index('created_at');
                }
            }
            if (Schema::hasColumn('quotes', 'status')) {
                $hasStatusIndex = DB::select("SHOW INDEX FROM quotes WHERE Key_name = 'quotes_status_index'");
                if (count($hasStatusIndex) === 0) {
                    $table->index('status');
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('products_is_active_index');
            $table->dropIndex('products_stock_index');
        });

        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'created_at')) {
                $table->dropIndex('orders_created_at_index');
            }
            if (Schema::hasColumn('orders', 'status')) {
                $table->dropIndex('orders_status_index');
            }
        });

        Schema::table('quotes', function (Blueprint $table) {
            if (Schema::hasColumn('quotes', 'created_at')) {
                $table->dropIndex('quotes_created_at_index');
            }
            if (Schema::hasColumn('quotes', 'status')) {
                $table->dropIndex('quotes_status_index');
            }
        });
    }
};
