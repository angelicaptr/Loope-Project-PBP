<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
           [
                'name' => 'Tas Rajut Warna-warni',
                'price' => 185000,
                'stock' => 15,
                'category_id' => 10, 
                'image' => 'products/sweater-rajut-1.jpeg',
            ]
        ];

        foreach ($products as $productData) {
            try {
                // Download image from URL
                $response = \Illuminate\Support\Facades\Http::timeout(30)->get($productData['image_url']);
                
                if ($response->successful()) {
                    // Save image to storage
                    $imagePath = 'products/' . $productData['filename'];
                    \Illuminate\Support\Facades\Storage::disk('public')->put($imagePath, $response->body());
                    
                    // Update product with image path and name
                    \App\Models\Product::where('id', $productData['id'])->update([
                        'name' => $productData['name'],
                        'image' => $imagePath
                    ]);
                    
                    $this->command->info("Downloaded and saved: {$productData['name']}");
                } else {
                    $this->command->error("Failed to download image for: {$productData['name']}");
                }
            } catch (\Exception $e) {
                $this->command->error("Error processing {$productData['name']}: " . $e->getMessage());
            }
        }
    }
}
