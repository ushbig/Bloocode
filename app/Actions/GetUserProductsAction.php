<?php

namespace App\Actions;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetUserProductsAction
{
    public function execute(int $userId): LengthAwarePaginator
    {
        return Product::with(['owner', 'files'])
            ->where('user_id', $userId)
            ->paginate(15);
    }
}
