<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ensure products table has the is_active column used by admin dashboard and views.
     */
    public function up(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (!Schema::hasColumn('products', 'is_active')) {
                    $table->boolean('is_active')->default(true);
                }
            });

            // Backfill: set is_active = 1 where it's null (for older records)
            if (Schema::hasColumn('products', 'is_active')) {
                DB::table('products')->whereNull('is_active')->update(['is_active' => 1]);
            }
        }
    }

    /**
     * Reverse the changes.
     */
    public function down(): void
    {
        if (Schema::hasTable('products')) {
            Schema::table('products', function (Blueprint $table) {
                if (Schema::hasColumn('products', 'is_active')) {
                    $table->dropColumn('is_active');
                }
            });
        }
    }
};

