<?php

declare(strict_types=1);

namespace app\interfaces;

interface RepositoryInterface
{
    public function findById(int $id): ?object;
    public function findAll(): array;
    public function save(object $model): bool;
    public function delete(object $model): bool;
}



