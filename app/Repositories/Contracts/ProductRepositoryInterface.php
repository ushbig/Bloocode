<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProductRepositoryInterface
{
    public function all(): Collection;

    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function find(int $id): ?Product;

    public function findWithRelations(int $id, array $relations = []): ?Product;

    public function create(array $data): Product;

    public function update(Product $product, array $data): Product;

    public function delete(Product $product): bool;

    public function getByUser(int $userId, int $perPage = 15): LengthAwarePaginator;

    public function filterAndSort(array $filters = [], string $sortBy = 'created_at', string $sortOrder = 'desc', int $perPage = 15): LengthAwarePaginator;
}
