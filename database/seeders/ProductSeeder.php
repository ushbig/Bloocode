<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductFile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $creator = User::where('role', 'creator')->first();

        if (!$creator) {
            $this->command->warn('No creator found. Run UserSeeder first.');
            return;
        }

        // Create sample products
        $products = [
            [
                'title' => 'Complete Laravel Course',
                'description' => 'Learn Laravel from scratch with this comprehensive video course.',
                'price' => 49.99,
                'status' => 'published',
            ],
            [
                'title' => 'PHP Best Practices eBook',
                'description' => 'A detailed guide on modern PHP development practices.',
                'price' => 19.99,
                'status' => 'published',
            ],
            [
                'title' => 'Vue.js Components Pack',
                'description' => 'A collection of reusable Vue.js components for your projects.',
                'price' => 29.99,
                'status' => 'draft',
            ],
        ];

        foreach ($products as $productData) {
            $product = Product::create([
                'user_id' => $creator->id,
                'title' => $productData['title'],
                'description' => $productData['description'],
                'price' => $productData['price'],
                'status' => $productData['status'],
            ]);

            // Create a dummy file for each product
            $dummyContent = "This is a sample file for: {$product->title}";
            $filename = "product_{$product->id}_sample.txt";
            Storage::disk('local')->put("products/{$filename}", $dummyContent);

            ProductFile::create([
                'product_id' => $product->id,
                'path' => "products/{$filename}",
                'size' => strlen($dummyContent),
                'type' => 'txt',
            ]);
        }
    }
}
