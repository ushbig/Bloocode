<?php

namespace App\Repositories\Contracts;

use App\Models\Purchase;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PurchaseRepositoryInterface
{
    public function create(array $data): Purchase;

    public function findByUserAndProduct(int $userId, int $productId): ?Purchase;

    public function getByUser(int $userId, int $perPage = 15): LengthAwarePaginator;

    public function hasUserPurchased(int $userId, int $productId): bool;
}
