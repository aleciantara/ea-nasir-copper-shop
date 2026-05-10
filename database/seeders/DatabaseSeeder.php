<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(RoleSeeder::class);

        $superAdmin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'phone' => '+620000000001',
                'password' => 'password',
                'is_active' => true,
            ],
        );
        $superAdmin->syncRoles(['super-admin']);

        $manager = User::query()->updateOrCreate(
            ['email' => 'manager@example.com'],
            [
                'name' => 'Store Manager',
                'phone' => '+620000000002',
                'password' => 'password',
                'is_active' => true,
            ],
        );
        $manager->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'cashier@example.com'],
            [
                'name' => 'Cashier',
                'phone' => '+620000000003',
                'password' => 'password',
                'is_active' => true,
            ],
        )->syncRoles(['cashier']);

        User::query()->updateOrCreate(
            ['email' => 'warehouse@example.com'],
            [
                'name' => 'Warehouse',
                'phone' => '+620000000004',
                'password' => 'password',
                'is_active' => true,
            ],
        )->syncRoles(['warehouse']);

        User::query()->updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer',
                'phone' => '+620000000005',
                'password' => 'password',
                'is_active' => true,
            ],
        )->syncRoles(['customer']);

        $this->call(CatalogSeeder::class);
    }
}
