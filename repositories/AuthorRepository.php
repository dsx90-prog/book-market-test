<?php

declare(strict_types=1);

namespace app\repositories;

use app\dto\base\SearchProvider;
use app\interfaces\AuthorRepositoryInterface;
use app\interfaces\SearchModelInterface;
use app\interfaces\SearchProviderInterface;
use app\models\Author;
use Throwable;
use yii\db\Exception;
use yii\db\StaleObjectException;

final class AuthorRepository implements AuthorRepositoryInterface
{
    public function __construct(
        protected SearchModelInterface $searchModel
    ) {
    }

    public function findById(int $id): ?Author
    {
        return Author::findOne($id);
    }

    public function findAll(): array
    {
        return Author::find()->all();
    }

    /**
     * @throws Exception
     */
    public function save(object $model): bool
    {
        return $model->save();
    }

    /**
     * @throws StaleObjectException
     * @throws Throwable
     */
    public function delete(object $model): bool
    {
        return (bool) $model->delete();
    }

    /**
     * @param array $params
     * @return SearchProvider
     */
    public function search(array $params): SearchProviderInterface
    {
        return new SearchProvider(
            searchModel: $this->searchModel,
            dataProvider: $this->searchModel->search($params)
        );
    }

    /**
     * @return array<int, array{id: int, full_name: string, books_count: int}>
     */
    public function getTopAuthorsByYear(int $year, int $limit = 10): array
    {
        return Author::find()
            ->select([
                'author.id',
                'author.full_name',
                'COUNT(DISTINCT book.id) as books_count'
            ])
            ->leftJoin('book_author', 'book_author.author_id = author.id')
            ->leftJoin('book', 'book.id = book_author.book_id AND book.year = :year', [':year' => $year])
            ->groupBy(['author.id', 'author.full_name'])
            ->having('books_count > 0')
            ->orderBy(['books_count' => SORT_DESC])
            ->limit($limit)
            ->asArray()
            ->all();
    }

    public function getAuthors(): array
    {
        return Author::find()->orderBy('full_name')->all();
    }
}



