<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface RepositoryInterface
{
    public function getModelClass(): string;

    public function getQuery(): Builder;

    public function findWhere(array $conditions = [], array $relations = []): Builder;

    /** @return Collection|array<Model> */
    public function getByIds(array $ids): Collection;

    /** @return Collection|array<Model> */
    public function getAll(): Collection;

    public function getFirstWhere(...$params): ?Model;

    public function getOneById(
        $id,
        array $relations = [],
        array $whereHas = [],
        array $wheres = []
    ): Model;

    public function create(array $data): Model;
}
