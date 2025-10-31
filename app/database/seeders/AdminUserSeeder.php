<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Crea o actualiza un usuario admin de prueba
        $email = 'admin@industriasp.local';
        $exists = DB::table('users')->where('email', $email)->first();
        if ($exists) {
            DB::table('users')->where('email', $email)->update([
                'name' => 'Admin IndustriaSP',
                'password' => Hash::make('Admin1234!'),
                'is_admin' => true,
            ]);
        } else {
            DB::table('users')->insert([
                'name' => 'Admin IndustriaSP',
                'email' => $email,
                'password' => Hash::make('Admin1234!'),
                'is_admin' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}

