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
        // Admin
        User::create([
            'name'     => 'Admin',
            'username' => 'admin',
            'email'    => 'admin@mrdevshop.com',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        // Staff
        User::create([
            'name'     => 'Staff',
            'username' => 'staff',
            'email'    => 'staff@mrdevshop.com',
            'password' => bcrypt('password'),
            'role'     => 'staff',
        ]);

        $this->call([
            ProductSeeder::class,
            CustomerSeeder::class,
        ]);
    }
}
