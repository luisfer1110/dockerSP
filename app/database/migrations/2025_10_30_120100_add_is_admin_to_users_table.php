<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Ejecuta sobre la conexión 'admin' para afectar la BD del panel
        Schema::connection('admin')->table('users', function (Blueprint $table) {
            if (!Schema::connection('admin')->hasColumn('users', 'is_admin')) {
                $table->boolean('is_admin')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::connection('admin')->table('users', function (Blueprint $table) {
            if (Schema::connection('admin')->hasColumn('users', 'is_admin')) {
                $table->dropColumn('is_admin');
            }
        });
    }
};
