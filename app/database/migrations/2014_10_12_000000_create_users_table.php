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
        // Si la tabla no existe, la creamos con el esquema estándar de Laravel
        if (!Schema::hasTable('users')) {
            Schema::create('users', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('email')->unique();
                $table->timestamp('email_verified_at')->nullable();
                $table->string('password');
                $table->boolean('is_admin')->default(false);
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // Si la tabla ya existe (por ejemplo, en una BD existente), añadimos columnas faltantes
        // de forma segura para compatibilizar con el esquema estándar de Laravel.
        $columnsToEnsure = [
            'name' => fn (Blueprint $t) => $t->string('name')->nullable(),
            'email' => fn (Blueprint $t) => $t->string('email')->nullable(),
            'email_verified_at' => fn (Blueprint $t) => $t->timestamp('email_verified_at')->nullable(),
            'password' => fn (Blueprint $t) => $t->string('password')->nullable(),
            'is_admin' => fn (Blueprint $t) => $t->boolean('is_admin')->default(false),
            'remember_token' => fn (Blueprint $t) => $t->rememberToken(),
            'created_at' => fn (Blueprint $t) => $t->timestamp('created_at')->nullable(),
            'updated_at' => fn (Blueprint $t) => $t->timestamp('updated_at')->nullable(),
        ];

        foreach ($columnsToEnsure as $col => $adder) {
            if (Schema::hasTable('users') && !Schema::hasColumn('users', $col)) {
                Schema::table('users', function (Blueprint $table) use ($adder) {
                    $adder($table);
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
