<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\Contracts\PurchaseRepositoryInterface;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class FileDownloadService
{
    public function __construct(
        private PurchaseRepositoryInterface $purchaseRepository
    ) {}

    public function generateDownloadUrl(int $userId, Product $product): ?array
    {
        // Verify purchase
        if (!$this->purchaseRepository->hasUserPurchased($userId, $product->id)) {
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

    public function verifyAndServeFile(int $userId, Product $product, int $fileId): mixed
    {
        // Verify purchase
        if (!$this->purchaseRepository->hasUserPurchased($userId, $product->id)) {
            abort(403, 'Unauthorized');
        }

        $productFile = $product->files()->findOrFail($fileId);

        if (!Storage::disk('local')->exists($productFile->path)) {
            abort(404, 'File not found');
        }

        return Storage::disk('local')->download($productFile->path);
    }
}
