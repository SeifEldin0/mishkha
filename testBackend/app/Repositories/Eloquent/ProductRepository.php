<?php

namespace App\Repositories\Eloquent;

use App\Models\Product;
use App\Repositories\Contracts\ProductRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;

class ProductRepository implements ProductRepositoryInterface
{
    protected Product $model;

    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    protected function builder(): QueryBuilder
    {
        return QueryBuilder::for($this->model->newQuery())
            ->allowedIncludes(['category'])
            ->defaultSort('-id')
            ->allowedSorts(['id', 'name', 'price'])
            ->allowedFilters([
                AllowedFilter::exact('category_id'),
                AllowedFilter::scope('min_price'),
                AllowedFilter::scope('max_price'),
                AllowedFilter::partial('name'),
            ]);
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->builder()->paginate($perPage);
    }

    public function find(int $id): Product
    {
        return $this->model->with('category')->findOrFail($id);
    }

    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Product
    {
        $product = $this->find($id);
        $product->update($data);
        return $product->fresh('category');
    }

    public function delete(int $id): void
    {
        $product = $this->find($id);
        $product->delete();
    }
}