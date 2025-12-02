<?php

declare(strict_types=1);

namespace app\interfaces;

interface NotificationServiceInterface
{
    public function send(string $type, string $recipient, string $message, array $context = []): bool;
    public function sendBulk(string $type, array $recipients, string $message, array $context = []): array;
    public function canHandle(string $type): bool;
}
