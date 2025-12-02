<?php

declare(strict_types=1);

namespace app\repositories;

use app\dto\base\SearchProvider;
use app\interfaces\BookRepositoryInterface;
use app\interfaces\SearchModelInterface;
use app\interfaces\SearchProviderInterface;
use app\models\Book;
use app\models\BookAuthor;
use InvalidArgumentException;
use Throwable;
use Yii;
use yii\db\Exception;
use yii\db\StaleObjectException;

final class BookRepository implements BookRepositoryInterface
{
    public function __construct(
        protected SearchModelInterface $searchModel
    ) {
    }

    public function findById(int $id): ?Book
    {
        return Book::findOne($id);
    }
    
    public function findByIdWithAuthors(int $id): ?Book
    {
        return Book::find()
            ->where(['id' => $id])
            ->with(['authors' => function($query) {
                $query->select(['id', 'full_name']);
            }])
            ->one();
    }

    public function findAll(): array
    {
        return Book::find()->all();
    }

    public function save(object $model): bool
    {
        if (!$model instanceof Book) {
            throw new InvalidArgumentException('Model must be instance of Book');
        }

        return $model->save();
    }

    /**
     * @throws StaleObjectException
     * @throws Throwable
     */
    public function delete(object $model): bool
    {
        if (!$model instanceof Book) {
            throw new InvalidArgumentException('Model must be instance of Book');
        }

        return (bool) $model->delete();
    }

    public function search(array $params): SearchProviderInterface
    {
        return new SearchProvider(
            searchModel: $this->searchModel,
            dataProvider: $this->searchModel->search($params),
        );
    }

    /**
     * @throws Exception
     */
    public function saveWithAuthors(Book $book, array $authorIds): bool
    {
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            if (!$book->save()) {
                $transaction->rollBack();
                return false;
            }

            // Delete old relations
            BookAuthor::deleteAll(['book_id' => $book->id]);

            // Add new relations
            foreach ($authorIds as $authorId) {
                $bookAuthor = new BookAuthor();
                $bookAuthor->book_id = $book->id;
                $bookAuthor->author_id = (int) $authorId;
                
                if (!$bookAuthor->save()) {
                    $transaction->rollBack();
                    return false;
                }
            }

            $transaction->commit();
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Error saving book with authors: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getBooksByAuthorAndYear(int $authorId, int $year): array
    {
        return Book::find()
            ->joinWith('authors')
            ->where(['author.id' => $authorId, 'book.year' => $year])
            ->all();
    }
}



