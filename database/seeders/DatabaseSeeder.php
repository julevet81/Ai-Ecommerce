<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RolesAndPermissionsSeeder::class);

        $admin = User::query()->firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test Admin',
                'password' => 'password',
                'is_admin' => true,
                'account_type' => 'user',
                'seller_status' => 'not_requested',
            ]
        );

        $admin->assignRole('admin');

        $seller = User::query()->firstOrCreate(
            ['email' => 'seller@example.com'],
            [
                'name' => 'Demo Seller',
                'password' => 'password',
                'is_admin' => false,
                'account_type' => 'seller',
                'seller_status' => 'approved',
                'seller_requested_at' => now(),
                'seller_approved_at' => now(),
                'seller_approved_by' => $admin->id,
            ]
        );

        $seller->assignRole('seller');

        Store::query()->firstOrCreate(
            ['user_id' => $seller->id],
            [
                'name' => 'Demo Seller Store',
                'slug' => 'demo-seller-store',
                'description' => 'This is a demo vendor store for testing.',
                'is_active' => true,
            ]
        );
    }
}