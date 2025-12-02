<?php

declare(strict_types=1);

namespace app\interfaces;

interface SmsServiceInterface extends \app\interfaces\NotificationServiceInterface
{
    public function sendSms(string $phone, string $message): bool;
    public function sendBulkSms(array $phones, string $message): array;
}


