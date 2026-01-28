<?php

namespace App\Actions;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class DeleteProductAction
{
        public function execute(Product $product, int $userId): bool
    {
            // Check authorization
            if ($product->user_id !== $userId) {
                throw new \Illuminate\Auth\Access\AuthorizationException('You are not authorized to delete this product');
            }

        // Delete associated files from storage
        foreach ($product->files as $file) {
            Storage::disk('local')->delete($file->path);
        }

        // Soft delete the product
        return $product->delete();
    }
}
