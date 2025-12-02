<?php

declare(strict_types=1);

namespace app\interfaces;

use app\models\Book;

interface BookRepositoryInterface extends RepositoryInterface
{
    public function findById(int $id): ?Book;
    public function findByIdWithAuthors(int $id): ?Book;
    public function search(array $params): SearchProviderInterface;
    public function saveWithAuthors(Book $book, array $authorIds): bool;
    public function getBooksByAuthorAndYear(int $authorId, int $year): array;
}



