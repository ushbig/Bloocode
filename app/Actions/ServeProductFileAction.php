<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Support\Facades\Storage;

class ServeProductFileAction
{
    public function execute(int $userId, Product $product, int $fileId): mixed
    {
        // Verify purchase
        $hasPurchased = Purchase::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->where('status', 'completed')
            ->exists();

        if (!$hasPurchased) {
            abort(403, 'Unauthorized');
        }

        $productFile = $product->files()->findOrFail($fileId);

        if (!Storage::disk('local')->exists($productFile->path)) {
            abort(404, 'File not found');
        }

        return Storage::disk('local')->download($productFile->path);
    }
}
