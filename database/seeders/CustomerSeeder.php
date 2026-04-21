<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'name' => 'Putri Adelia',
            'phone' => '081234567890',
            'points' => 200,
        ]);

        Customer::create([
            'name' => 'Budi Santoso',
            'phone' => '081122334455',
            'points' => 50,
        ]);
        
        Customer::create([
            'name' => 'Ahmad Subardjo',
            'phone' => '081987654321',
            'points' => 10,
        ]);
    }
}
