<?php

declare(strict_types=1);

namespace app\services\notifications;

use Yii;
use yii\mail\MailerInterface;
use app\interfaces\LoggerInterface;

class EmailNotificationService extends BaseNotificationService
{
    protected string $type = 'email';
    private MailerInterface $mailer;
    
    public function __construct(MailerInterface $mailer, LoggerInterface $logger)
    {
        parent::__construct();
        $this->mailer = $mailer;
        $this->logger = $logger; // Теперь это свойство определено в родительском классе
    }

    public function send(string $type, string $recipient, string $message, array $context = []): bool
    {
        if (!$this->canHandle($type)) {
            return false;
        }

        try {
            $subject = $context['subject'] ?? 'Уведомление';
            
            $result = $this->mailer->compose()
                ->setTo($recipient)
                ->setFrom([Yii::$app->params['adminEmail'] => Yii::$app->name])
                ->setSubject($subject)
                ->setTextBody($message)
                ->send();
            
            if ($result) {
                $this->log("Email sent to {$recipient}");
            } else {
                $this->log("Failed to send email to {$recipient}", 'error');
            }
            
            return $result;
        } catch (\Exception $e) {
            $this->log('Email sending exception: ' . $e->getMessage(), 'error');
            return false;
        }
    }

    public function sendBulk(string $type, array $recipients, string $message, array $context = []): array
    {
        $results = [];
        
        foreach ($recipients as $recipient) {
            $results[$recipient] = $this->send($type, $recipient, $message, $context);
        }
        
        return $results;
    }
}
