<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Evitamos crear esta tabla si existe o si la BD actual ya maneja items de pedido
        // con otro nombre/estructura. Si es necesario, la crearemos manualmente más adelante.
        if (!Schema::hasTable('order_items')) {
            return; // no crear por ahora para evitar conflictos de FK con esquemas existentes
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
