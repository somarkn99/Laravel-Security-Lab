<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * Seeded accounts for training:
     * - admin@lab.test / admin123 (admin role)
     * - alice@lab.test / password (regular user)
     * - bob@lab.test / password (regular user)
     */
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(['email' => 'admin@lab.test'], [
            'name'     => 'Admin User',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'is_admin' => true,
        ]);

        // Regular users
        User::firstOrCreate(['email' => 'alice@lab.test'], [
            'name'     => 'Alice Smith',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'is_admin' => false,
        ]);

        User::firstOrCreate(['email' => 'bob@lab.test'], [
            'name'     => 'Bob Jones',
            'password' => Hash::make('password'),
            'role'     => 'user',
            'is_admin' => false,
        ]);

        // Only seed products if none exist
        if (Product::count() === 0) {
            Product::factory()->count(10)->create();
        }
    }
}
