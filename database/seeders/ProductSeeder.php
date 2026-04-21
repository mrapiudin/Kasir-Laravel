<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Architectural Blueprint Paper A1',
            'sku' => 'PAP-A1-PREM',
            'category' => 'Stationery',
            'price' => 150000,
            'stock' => 50,
            'description' => 'Kertas blueprint berkualitas premium ukuran A1 untuk keperluan arsitektur.',
        ]);

        Product::create([
            'name' => 'Precision Drafting Pen Set',
            'sku' => 'PEN-DRFT-X8',
            'category' => 'Stationery',
            'price' => 500000,
            'stock' => 25,
            'description' => 'Satu set pena drafting presisi tinggi dengan 8 ukuran ketebalan.',
        ]);

        Product::create([
            'name' => 'Wireless Mechanical Keyboard',
            'sku' => 'KBD-MECH-WLS',
            'category' => 'Electronics',
            'price' => 1450000,
            'stock' => 15,
            'description' => 'Keyboard mekanik nirkabel dengan switch tactile dan RGB backlight.',
        ]);

        Product::create([
            'name' => 'Ergonomic Office Chair',
            'sku' => 'FUR-CHR-ERG',
            'category' => 'Furniture',
            'price' => 2500000,
            'stock' => 10,
            'description' => 'Kursi kantor ergonomis dengan sandaran tangan layaknya kursi direktur.',
        ]);

        Product::create([
            'name' => 'USB-C Multiport Hub',
            'sku' => 'ACC-HUB-USBC',
            'category' => 'Electronics',
            'price' => 450000,
            'stock' => 45,
            'description' => 'Dongle USB-C dengan port HDMI, USB-A x3, dan port SD Card.',
        ]);
    }
}
