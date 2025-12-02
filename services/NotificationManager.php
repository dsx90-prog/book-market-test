<?php

declare(strict_types=1);

namespace app\services;

use app\interfaces\NotificationServiceInterface;
use Yii;

class NotificationManager
{
    /** @var NotificationServiceInterface[] */
    private array $strategies = [];

    public function __construct(iterable $strategies = [])
    {
        foreach ($strategies as $strategy) {
            if ($strategy instanceof NotificationServiceInterface) {
                $this->addStrategy($strategy);
            }
        }
    }

    public function addStrategy(NotificationServiceInterface $strategy): void
    {
        $this->strategies[] = $strategy;
    }

    public function send(string $type, string $recipient, string $message, array $context = []): bool
    {
        foreach ($this->strategies as $strategy) {
            if ($strategy->canHandle($type)) {
                return $strategy->send($type, $recipient, $message, $context);
            }
        }

        Yii::warning("No notification strategy found for type: {$type}");
        return false;
    }

    public function sendBulk(string $type, array $recipients, string $message, array $context = []): array
    {
        foreach ($this->strategies as $strategy) {
            if ($strategy->canHandle($type)) {
                return $strategy->sendBulk($type, $recipients, $message, $context);
            }
        }

        Yii::warning("No notification strategy found for type: {$type}");
        return array_fill_keys($recipients, false);
    }
}
