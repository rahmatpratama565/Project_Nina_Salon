<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role; // 👈 WAJIB

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'owner']);
        Role::create(['name' => 'pelanggan']);
    }
}