<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // kategori sweater rajut
            ['name' => 'Sweater Rajut Polos', 'price' => 150000, 'stock' => 10, 'category_id' => 10, 'image' => 'products/sweater-rajut-2.jpg'],
            ['name' => 'sweeter', 'price' => 85000, 'stock' => 3, 'category_id' => 10, 'image' => 'products/sweater-rajut-1.jpeg'],
            
            // kategori buku rajut
            ['name' => 'Buku Panduan Merajut untuk Pemula', 'price' => 50000, 'stock' => 20, 'category_id' => 1, 'image' => 'products/buku-rajut-1.jpg'],
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
