<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Role;
use App\Models\Permission;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // =========================
        // STEP 1: ROLE
        // =========================
        $admin = Role::create(['name' => 'admin']);
        $owner = Role::create(['name' => 'owner']);
        $pelanggan = Role::create(['name' => 'pelanggan']);

        // =========================
        // STEP 4: PERMISSION
        // =========================
        $permissions = [
            'manage_user',
            'manage_service',
            'manage_category',
            'manage_reservation',
            'view_report',
            'create_reservation',
            'create_review',
            'add_favorite'
            
        ];

        foreach ($permissions as $p) {
            Permission::create(['name' => $p]);
        }

        // =========================
        // STEP 5: HUBUNGKAN ROLE & PERMISSION
        // =========================
        // ambil semua permission
        $allPermissions = Permission::pluck('id');

        // ADMIN → semua akses
        $admin->permissions()->attach($allPermissions);

        // OWNER → hanya lihat laporan
        $owner->permissions()->attach(
            Permission::where('name', 'view_report')->first()->id
        );

        // PELANGGAN → tidak punya permission (default)

        // =========================
        // USER SEEDER
        // =========================
        $this->call([
            UserSeeder::class,
        ]);
    }
}