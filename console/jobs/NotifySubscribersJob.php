<?php

declare(strict_types=1);

namespace app\console\jobs;

use app\interfaces\NotificationServiceInterface;
use app\models\Book;
use Yii;
use yii\base\BaseObject;
use yii\queue\JobInterface;

class NotifySubscribersJob extends BaseObject implements JobInterface
{
    public int $bookId;
    private NotificationServiceInterface $notificationService;

    public function __construct(NotificationServiceInterface $notificationService, $config = [])
    {
        parent::__construct($config);
        $this->notificationService = $notificationService;
    }

    public function execute($queue): void
    {
        $book = Book::find()
            ->with(['authors.subscriptions'])
            ->where(['id' => $this->bookId])
            ->one();

        if (!$book) {
            Yii::error("Book {$this->bookId} not found for notification");
            return;
        }

        foreach ($book->authors as $author) {
            if (empty($author->subscriptions)) {
                continue;
            }

            // For SMS notifications
            $phones = array_column($author->subscriptions, 'phone');
            $message = sprintf(
                'Новая книга от %s: "%s" (%d)',
                $author->full_name,
                $book->title,
                $book->year
            );

            // Send SMS notifications
            $this->notificationService->sendBulk('sms', $phones, $message);

            // For email notifications
            $emails = array_filter(array_column($author->subscriptions, 'email'));
            if (!empty($emails)) {
                $emailMessage = "Уважаемый подписчик!\n\n" . $message . "\n\nС уважением,\nКоманда " . Yii::$app->name;

                $this->notificationService->sendBulk(
                    'email',
                    $emails,
                    $emailMessage,
                    ['subject' => 'Новая книга от вашего любимого автора']
                );
            }
        }
    }
}
