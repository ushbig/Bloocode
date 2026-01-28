<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class GenerateDownloadUrlAction
{
    public function execute(int $userId, Product $product): ?array
    {
        // Verify purchase
        $hasPurchased = Purchase::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->where('status', 'completed')
            ->exists();

        if (!$hasPurchased) {
            return null;
        }

        // Get the first file
        $productFile = $product->files()->first();

        if (!$productFile) {
            return null;
        }

        // Generate temporary signed URL (expires in 1 hour)
        $url = URL::temporarySignedRoute(
            'download.file',
            now()->addHour(),
            ['product' => $product->id, 'file' => $productFile->id]
        );

        return [
            'download_url' => $url,
            'expires_at' => now()->addHour(),
        ];
    }
}
