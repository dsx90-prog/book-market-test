<?php

declare(strict_types=1);

namespace app\services\notifications;

use app\interfaces\NotificationServiceInterface;
use Yii;

use app\interfaces\LoggerInterface;

abstract class BaseNotificationService implements NotificationServiceInterface
{
    protected string $type;
    protected ?LoggerInterface $logger = null;
    
    public function __construct()
    {
        // Конструктор оставлен для совместимости
    }
    
    public function canHandle(string $type): bool
    {
        return $this->type === $type;
    }
    
    protected function log(string $message, string $level = 'info', array $context = []): void
    {
        if ($this->logger instanceof LoggerInterface) {
            $this->logger->$level($message, array_merge([
                'service' => 'notification',
                'type' => $this->type
            ], $context));
        } else {
            // Fallback на стандартное логирование Yii2
            $logMessage = "[Notification][{$this->type}] {$message}";
            if (!empty($context)) {
                $logMessage .= ' ' . json_encode($context, JSON_UNESCAPED_UNICODE);
            }
            Yii::$level($logMessage);
        }
    }
}
