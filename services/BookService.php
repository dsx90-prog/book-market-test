<?php

declare(strict_types=1);

namespace app\services;

use app\interfaces\BookRepositoryInterface;
use app\interfaces\FileStorageInterface;
use app\interfaces\SearchProviderInterface;
use app\interfaces\SmsServiceInterface;
use app\models\Book;
use app\console\jobs\NotifySubscribersJob;
use RuntimeException;
use yii\db\Exception;
use yii\web\UploadedFile;
use Yii;
use yii\queue\Queue;

final readonly class BookService
{
    public function __construct(
        private BookRepositoryInterface         $bookRepository,
        private FileStorageInterface            $fileStorage,
        private Queue                           $queue,
        private SmsServiceInterface             $smsService,
    ) {}

    public function findById(int $id): ?Book
    {
        return $this->bookRepository->findByIdWithAuthors($id);
    }

    public function search(array $params): SearchProviderInterface
    {
        return $this->bookRepository->search($params);
    }

    /**
     * @throws RuntimeException|Exception When transaction fails
     */
    public function create(Book $book, array $authorIds, ?UploadedFile $imageFile = null): bool
    {
        $transaction = Yii::$app->db->beginTransaction();
        
        try {
            if ($imageFile !== null) {
                $this->handleImageUpload($book, $imageFile);
            }

            if (!$this->bookRepository->saveWithAuthors($book, $authorIds)) {
                throw new RuntimeException('Failed to save book with authors');
            }

            // Add notification to queue
            $this->queue->push(new NotifySubscribersJob(
                $this->smsService,
                ['bookId' => $book->id]
            ));
            $transaction->commit();
            
            return true;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Error creating book: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * @throws RuntimeException|Exception When transaction fails
     */
    public function update(Book $book, array $authorIds, ?UploadedFile $imageFile = null): bool
    {
        $transaction = Yii::$app->db->beginTransaction();
        $oldCoverImage = $book->getOldAttribute('cover_image');
        
        try {
            if ($imageFile !== null) {
                $this->handleImageUpload($book, $imageFile);
            }

            if (!$this->bookRepository->saveWithAuthors($book, $authorIds)) {
                throw new RuntimeException('Failed to update book with authors');
            }

            // Delete old image only after successful update
            if ($imageFile !== null && $oldCoverImage) {
                $this->fileStorage->delete($oldCoverImage, 'books');
            }
            
            $transaction->commit();
            return true;
            
        } catch (\Exception $e) {
            // Rollback transaction and clean up new image if it was uploaded
            if ($imageFile !== null && $book->cover_image && $book->cover_image !== $oldCoverImage) {
                $this->fileStorage->delete($book->cover_image, 'books');
            }
            
            $transaction->rollBack();
            Yii::error('Error updating book: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * @throws RuntimeException|Exception When deletion fails
     */
    public function delete(Book $book): bool
    {
        $transaction = Yii::$app->db->beginTransaction();
        $coverImage = $book->cover_image;
        
        try {
            if (!$this->bookRepository->delete($book)) {
                throw new RuntimeException('Failed to delete book');
            }
            
            // Delete cover image after successful deletion from database
            if ($coverImage !== null) {
                $this->fileStorage->delete($coverImage, 'books');
            }
            
            $transaction->commit();
            return true;
            
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Error deleting book: ' . $e->getMessage());
            throw $e;
        }
    }

    public function getCoverImageUrl(Book $book): string
    {
        if ($book->cover_image !== null) {
            return $this->fileStorage->getUrl($book->cover_image, 'books');
        }
        
        return Yii::getAlias('@web/images/no-cover.png');
    }

    /**
     * Handles image upload for a book
     * @param Book $book
     * @param UploadedFile $imageFile
     * @throws RuntimeException If upload fails
     */
    private function handleImageUpload(Book $book, UploadedFile $imageFile): void
    {
        $book->imageFile = $imageFile;
        
        if (!$book->validate(['imageFile'])) {
            throw new RuntimeException(implode(' ', $book->getFirstErrors()));
        }
        
        // Delete old image if exists
        if ($book->cover_image) {
            $this->fileStorage->delete($book->cover_image, 'books');
        }
        
        $filename = $this->fileStorage->upload($imageFile, 'books');
        if ($filename === null) {
            throw new RuntimeException('Не удалось загрузить изображение');
        }
        
        $book->cover_image = $filename;
        $book->imageFile = null; // Reset to prevent validation issues
    }
}



