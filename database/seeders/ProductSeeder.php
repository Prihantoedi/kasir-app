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
        //
        // Product::truncate(); // bersihkan dulu data lama
        Product::query()->delete();

        $products = [
            ['name' => 'Aqua Botol 600ml', 'bardcode' => '8998888000011', 'price' => 5000, 'stock' => 100],
            ['name' => 'Roti Tawar Sari Roti', 'bardcode' => '8998824567002', 'price' => 12000, 'stock' => 50],
            ['name' => 'Indomie Goreng', 'bardcode' => '8998888000035', 'price' => 3500, 'stock' => 200],
            ['name' => 'Beng Beng', 'bardcode' => '8996001351112', 'price' => 2500, 'stock' => 150],
            ['name' => 'Coca Cola 250ml', 'bardcode' => '8998888888888', 'price' => 7000, 'stock' => 80],
            ['name' => 'Kopi Kapal Api Sachet', 'bardcode' => '8999999888888', 'price' => 2000, 'stock' => 120],
            ['name' => 'Teh Botol Sosro 350ml', 'bardcode' => '8998888999999', 'price' => 6000, 'stock' => 60],
        ];

        foreach ($products as $p) {
            Product::create($p);
        }
    }
}
