<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Buku Rajut',
            'Alat Merajut',
            'Jaket Rajut',
            'Vest Rajut',
            'Topi Rajut',
            'Tas Rajut',
            'Dompet Rajut',
            'Aksesoris Rajut',
            'Hiasan Rajut',
            'Sweater Rajut'
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create(['name' => $category]);
        }
    }
}
