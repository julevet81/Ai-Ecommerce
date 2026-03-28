<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'access admin panel',
            'access seller panel',
            'manage users',
            'approve seller requests',
            'manage categories',
            'manage products',
            'manage stores',
            'manage own products',
            'manage own store',
        ];

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $adminRole = Role::query()->firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $sellerRole = Role::query()->firstOrCreate(['name' => 'seller', 'guard_name' => 'web']);
        $userRole = Role::query()->firstOrCreate(['name' => 'user', 'guard_name' => 'web']);

        $adminRole->syncPermissions($permissions);
        $sellerRole->syncPermissions([
            'access seller panel',
            'manage own products',
            'manage own store',
        ]);
        $userRole->syncPermissions([]);

        User::query()->where('is_admin', true)->get()->each(function (User $user) use ($adminRole): void {
            $user->assignRole($adminRole);
        });

        User::query()->whereDoesntHave('roles')->get()->each(function (User $user) use ($userRole): void {
            $user->assignRole($userRole);
        });
    }
}