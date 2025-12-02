<?php

declare(strict_types=1);

namespace app\services;

use app\dto\base\SearchProvider;
use app\interfaces\AuthorRepositoryInterface;
use app\models\Author;

final readonly class AuthorService
{
    public function __construct(
        private AuthorRepositoryInterface $authorRepository
    ) {}

    public function findById(int $id): ?Author
    {
        return $this->authorRepository->findById($id);
    }

    public function findAll(): array
    {
        return $this->authorRepository->findAll();
    }

    public function getAuthors(): array
    {
        return $this->authorRepository->getAuthors();
    }

    public function search(array $params): SearchProvider
    {
        return $this->authorRepository->search($params);
    }

    public function create(Author $author): bool
    {
        return $this->authorRepository->save($author);
    }

    public function update(Author $author): bool
    {
        return $this->authorRepository->save($author);
    }

    public function delete(Author $author): bool
    {
        return $this->authorRepository->delete($author);
    }

    public function getTopAuthorsByYear(int $year, int $limit = 10): array
    {
        return $this->authorRepository->getTopAuthorsByYear($year, $limit);
    }
}



