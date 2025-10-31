<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ensure orders table has timestamp columns used by dashboard queries.
     */
    public function up(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                // Add created_at if missing
                if (!Schema::hasColumn('orders', 'created_at')) {
                    $table->timestamp('created_at')->nullable();
                }
                // Add updated_at if missing
                if (!Schema::hasColumn('orders', 'updated_at')) {
                    $table->timestamp('updated_at')->nullable();
                }
            });

            // Backfill created_at to current timestamp where it's null
            DB::table('orders')->whereNull('created_at')->update([
                'created_at' => DB::raw('CURRENT_TIMESTAMP')
            ]);
        }
    }

    /**
     * Reverse the changes.
     */
    public function down(): void
    {
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (Schema::hasColumn('orders', 'updated_at')) {
                    $table->dropColumn('updated_at');
                }
                if (Schema::hasColumn('orders', 'created_at')) {
                    $table->dropColumn('created_at');
                }
            });
        }
    }
};
