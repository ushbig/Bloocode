<?php

namespace App\Actions;

use App\Models\Product;
use App\Models\Purchase;

class ProcessPurchaseAction
{
    public function execute(int $userId, Product $product): Purchase
    {
        // Check if already purchased
        $existingPurchase = Purchase::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($existingPurchase) {
            return $existingPurchase;
        }

        // Create new purchase (simulated payment)
        return Purchase::create([
            'user_id' => $userId,
            'product_id' => $product->id,
            'amount' => $product->price,
            'status' => 'completed',
        ]);
    }
}
