<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (!Admin::where('email', 'admin@industriasp.local')->exists()) {
            Admin::create([
                'name' => 'Administrador',
                'email' => 'admin@industriasp.local',
                'password' => Hash::make('Admin1234!'),
                'is_superadmin' => true,
            ]);
        }
    }
}

