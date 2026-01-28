<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\ProductFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CreateProductAction
{
    public function execute(int $userId, array $data, ?UploadedFile $file = null): Product
    {
        // Create the product
        $product = Product::create([
            'user_id' => $userId,
            'title' => $data['title'],
            'description' => $data['description'],
            'price' => $data['price'],
            'status' => $data['status'] ?? 'draft',
        ]);

        // Handle file upload if provided
        if ($file) {
            $path = $file->store('products', 'local');

            ProductFile::create([
                'product_id' => $product->id,
                'path' => $path,
                'size' => $file->getSize(),
                'type' => $file->getClientOriginalExtension(),
            ]);
        }

        return $product->load(['owner', 'files']);
    }
}
