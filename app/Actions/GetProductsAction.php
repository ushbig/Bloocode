<?php

namespace App\Actions;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetProductsAction
{
    public function execute(array $filters = [], string $sortBy = 'created_at', string $sortOrder = 'desc'): LengthAwarePaginator
    {
        $query = Product::with(['owner', 'files']);

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (isset($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        return $query->orderBy($sortBy, $sortOrder)->paginate(15);
    }
}
