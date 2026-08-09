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

       $permissions = [

    // =========================
    // RESERVATION
    // =========================
    'create_reservation',
    'view_reservation',
    'update_reservation',
    'delete_reservation',

    // =========================
    // SERVICE
    // =========================
    'view_service',
    'create_service',
    'update_service',
    'delete_service',

    // =========================
    // CATEGORY
    // =========================
    'view_category',
    'create_category',
    'update_category',
    'delete_category',

    // =========================
    // USER
    // =========================
    'view_user',
    'create_user',
    'update_user',
    'delete_user',

    // =========================
    // ROLE
    // =========================
    'view_role',
    'create_role',
    'update_role',
    'delete_role',

    // =========================
    // PERMISSION
    // =========================
    'view_permission',
    'create_permission',
    'update_permission',
    'delete_permission',

    // =========================
    // REPORT
    // =========================
    'view_report',
    'export_report',

    // =========================
    // PAYMENT
    // =========================
    'create_payment',
    'view_payment',
    'verify_payment',

    // =========================
    // REVIEW
    // =========================
    'create_review',
    'update_review',
    'delete_review',

    // =========================
    // FAVORITE
    // =========================
    'add_favorite',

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