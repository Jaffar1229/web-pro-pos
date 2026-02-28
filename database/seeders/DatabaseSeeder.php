<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // create three users with different roles
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'phone' => '081100000001',
            'role' => 'admin',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@example.com',
            'phone' => '081100000002',
            'role' => 'cashier',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'phone' => '081100000003',
            'role' => 'manager',
            'password' => Hash::make('password'),
        ]);

        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            CustomerSeeder::class,
            TransactionSeeder::class,
            TransactionDetailSeeder::class,
        ]);
    }
}
