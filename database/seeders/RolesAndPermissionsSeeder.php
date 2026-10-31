<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Membuat Permission
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'manage all posts']);
        Permission::create(['name' => 'manage own posts']);

        // Membuat Role
        $adminRole = Role::create(['name' => 'admin']);
        $editorRole = Role::create(['name' => 'editor']);
        $authorRole = Role::create(['name' => 'author']);
        $subscriberRole = Role::create(['name' => 'subscriber']);

        // Menetapkan Permission ke Role
        $adminRole->givePermissionTo(Permission::all());
        $editorRole->givePermissionTo(['manage all posts']);
        $authorRole->givePermissionTo(['manage own posts']);

        // Membuat Akun Admin Default
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');
    }
}
