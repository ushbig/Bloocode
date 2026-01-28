<?php

namespace App\Repositories;

use App\Models\Purchase;
use App\Repositories\Contracts\PurchaseRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PurchaseRepository implements PurchaseRepositoryInterface
{
    public function create(array $data): Purchase
    {
        return Purchase::create($data);
    }

    public function findByUserAndProduct(int $userId, int $productId): ?Purchase
    {
        return Purchase::where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();
    }

    public function getByUser(int $userId, int $perPage = 15): LengthAwarePaginator
    {
        return Purchase::with('product')
            ->where('user_id', $userId)
            ->latest()
            ->paginate($perPage);
    }

    public function hasUserPurchased(int $userId, int $productId): bool
    {
        return Purchase::where('user_id', $userId)
            ->where('product_id', $productId)
            ->where('status', 'completed')
            ->exists();
    }
}
