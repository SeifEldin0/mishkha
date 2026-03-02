<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Contracts\CategoryRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;

class CategoryRepository implements CategoryRepositoryInterface
{
    protected Category $model;

    public function __construct(Category $model)
    {
        $this->model = $model;
    }

    protected function builder(): QueryBuilder
    {
        return QueryBuilder::for($this->model->newQuery())
            ->defaultSort('id')
            ->allowedSorts(['id', 'name'])
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('name'),
            ]);
    }

    public function paginate(int $perPage = 10): LengthAwarePaginator
    {
        return $this->builder()->paginate($perPage);
    }

    public function find(int $id): Category
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Category
    {
        return $this->model->create($data);
    }

    public function update(int $id, array $data): Category
    {
        $category = $this->find($id);
        $category->update($data);
        return $category->fresh();
    }

    public function delete(int $id): void
    {
        $category = $this->find($id);
        $category->delete();
    }
}