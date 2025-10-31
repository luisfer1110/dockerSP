<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('quotes', 'created_at') || !Schema::hasColumn('quotes', 'updated_at')) {
            Schema::table('quotes', function (Blueprint $table) {
                // Agregar timestamps como columnas NULL para compatibilidad retroactiva
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        // Solo eliminar si fueron agregados por esta migración
        if (Schema::hasColumn('quotes', 'created_at')) {
            Schema::table('quotes', function (Blueprint $table) {
                $table->dropColumn('created_at');
            });
        }
        if (Schema::hasColumn('quotes', 'updated_at')) {
            Schema::table('quotes', function (Blueprint $table) {
                $table->dropColumn('updated_at');
            });
        }
    }
};

