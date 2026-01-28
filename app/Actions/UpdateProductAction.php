<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\ProductFile;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class UpdateProductAction
{
        public function execute(Product $product, int $userId, array $data, ?UploadedFile $file = null): Product
    {
            // Check authorization
            if ($product->user_id !== $userId) {
                throw new \Illuminate\Auth\Access\AuthorizationException('You are not authorized to update this product');
            }

        // Update product data
        $product->update($data);

        // Handle file replacement if provided
        if ($file) {
            // Delete old files
            foreach ($product->files as $oldFile) {
                Storage::disk('local')->delete($oldFile->path);
                $oldFile->delete();
            }

            // Upload new file
            $path = $file->store('products', 'local');

            ProductFile::create([
                'product_id' => $product->id,
                'path' => $path,
                'size' => $file->getSize(),
                'type' => $file->getClientOriginalExtension(),
            ]);
        }

        return $product->fresh(['owner', 'files']);
    }
}
