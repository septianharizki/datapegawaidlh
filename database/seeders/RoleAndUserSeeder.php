<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndUserSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Buat Roles (Peran)
        $superAdminRole = Role::create(['name' => 'Super Admin']);
        $adminDinasRole = Role::create(['name' => 'Admin Dinas']);
        $kepalaDinasRole = Role::create(['name' => 'Kepala Dinas']);
        $kabidRole = Role::create(['name' => 'Kabid Kepegawaian']);
        
        // Buat Permissions (Hak Akses) - Contoh
        // Permission untuk mengelola data master
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'manage unit kerja']);

        // Permission untuk mengelola data pegawai (CRUD)
        Permission::create(['name' => 'manage pegawai']);

        // Permission untuk hanya melihat data
        Permission::create(['name' => 'view data']);

        // Berikan hak akses ke setiap peran
        // Super Admin bisa melakukan segalanya
        $superAdminRole->givePermissionTo(Permission::all());

        // Admin Dinas bisa mengelola pegawai
        $adminDinasRole->givePermissionTo('manage pegawai');
        $adminDinasRole->givePermissionTo('view data');

        // Kepala Dinas & Kabid hanya bisa melihat data
        $kepalaDinasRole->givePermissionTo('view data');
        $kabidRole->givePermissionTo('view data');


        // Buat User untuk setiap peran
        $superAdmin = User::create([
            'name' => 'Super Administrator',
            'username' => 'superadmin',
            'password' => Hash::make('password'),
        ]);
        $superAdmin->assignRole($superAdminRole);

        $adminDinas = User::create([
            'name' => 'Admin Dinas DLH',
            'username' => 'admindinas',
            'password' => Hash::make('password'),
        ]);
        $adminDinas->assignRole($adminDinasRole);

        $kepalaDinas = User::create([
            'name' => 'Ahmad Husna', // Contoh nama dari data
            'username' => 'kepaladinas',
            'password' => Hash::make('password'),
        ]);
        $kepalaDinas->assignRole($kepalaDinasRole);
        
        $kabid = User::create([
            'name' => 'Ahmad Syaikhon', // Contoh nama dari data
            'username' => 'kabid',
            'password' => Hash::make('password'),
        ]);
        $kabid->assignRole($kabidRole);
    }
}