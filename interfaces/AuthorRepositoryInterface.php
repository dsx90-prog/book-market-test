<?php

declare(strict_types=1);

namespace app\interfaces;

use app\models\Author;

interface AuthorRepositoryInterface extends RepositoryInterface
{
    public function findById(int $id): ?Author;
    
    /**
     * @param array $params
     * @return SearchProviderInterface
     */
    public function search(array $params): SearchProviderInterface;
    
    /**
     * @return array<int, array{id: int, full_name: string, books_count: int}>
     */
    public function getTopAuthorsByYear(int $year, int $limit = 10): array;

    /**
     * @return array<int, array{id: int, full_name: string}>
     */
    public function getAuthors(): array;
}

