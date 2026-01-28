<?php

namespace App\Actions;

use App\Models\Product;

class GetProductAction
{
    public function execute(int $productId): ?Product
    {
        return Product::with(['owner', 'files'])->find($productId);
    }
}
