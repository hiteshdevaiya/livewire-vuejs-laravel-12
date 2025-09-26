<?php

namespace App\Repositories;

use Illuminate\Contracts\Auth\Guard;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

abstract class Repository implements RepositoryInterface
{
    private string $modelClass;
    protected Model $model;
    protected Guard $auth;

    public function __construct(?string $modelClass = null)
    {
        $this->modelClass = $modelClass ?: self::guessModelClass();
        $this->model = app($this->modelClass);

        // This instantiation may fail during a console command if e.g. APP_KEY is empty,
        // rendering the whole installation failing.
        // attempt(fn () => $this->auth = app(Guard::class), false);
    }

    private static function guessModelClass(): string
    {
        return preg_replace('/(.+)\\\\Repositories\\\\(.+)Repository$/m', '$1\Models\\\$2', static::class);
    }

    public function getModelClass(): string
    {
        return $this->modelClass;
    }

    public function getQuery(): Builder
    {
        return $this->model->newQuery();
    }

    public function findWhere(array $conditions = [], array $relations = []): Builder
    {
        $query = $this->model->with($relations);

        foreach ($conditions as $key => $condition) {
            if (is_array($condition) && count($condition) === 3) {
                [$column, $operator, $value] = $condition;
                $query->where($column, $operator, $value);
            } elseif (is_array($condition) && count($condition) === 2) {
                [$column, $value] = $condition;
                $query->where($column, $value);
            } else {
                $query->where($key, $condition);
            }
        }

        return $query;
    }

    public function getOneById($id): ?Model
    {
        return $this->model->findOrFail($id);
    }

    /** @return Collection|array<Model> */
    public function getByIds(array $ids): Collection
    {
        return $this->model->find($ids);
    }

    /** @return Collection|array<Model> */
    public function getAll(): Collection
    {
        return $this->model->all();
    }

    public function getFirstWhere(...$params): ?Model
    {
        return $this->model->firstWhere(...$params);
    }

    public function getOneByIdWith(array $relations = [], array $whereHas = [], array $wheres = [], $id): Model
    {
        $query = $this->model->with($relations);

        foreach ($whereHas as $relation => $callback) {
            $query->whereHas($relation, $callback);
        }

        foreach ($wheres as $column => $value) {
            $query->where($column, $value);
        }

        return $query->findOrFail($id);
    }
}
