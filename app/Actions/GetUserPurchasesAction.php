<?php

namespace App\Actions;

use App\Models\Purchase;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class GetUserPurchasesAction
{
    public function execute(int $userId): LengthAwarePaginator
    {
        return Purchase::with('product')
            ->where('user_id', $userId)
            ->latest()
            ->paginate(15);
    }
}
