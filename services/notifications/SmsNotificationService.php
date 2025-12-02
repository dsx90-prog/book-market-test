<?php

declare(strict_types=1);

namespace app\services\notifications;

use yii\httpclient\Client;
use Exception;
use app\interfaces\LoggerInterface;
use app\interfaces\SmsServiceInterface;
use app\interfaces\NotificationServiceInterface;

class SmsNotificationService extends BaseNotificationService implements NotificationServiceInterface, SmsServiceInterface
{
    protected string $type = 'sms';
    private string $apiKey;
    private string $apiUrl;
    private Client $httpClient;
    
    public function __construct(
        string $apiKey,
        LoggerInterface $logger,
        Client $httpClient,
        string $apiUrl = 'https://smspilot.ru/api.php'
    ) {
        parent::__construct();
        $this->apiKey = $apiKey;
        $this->logger = $logger;
        $this->httpClient = $httpClient;
        $this->apiUrl = $apiUrl;
    }

    /**
     * @inheritdoc
     */
    public function send(string $type, string $recipient, string $message, array $context = []): bool
    {
        return $this->sendSmsInternal($type, $recipient, $message, $context);
    }
    
    /**
     * @inheritdoc
     */
    public function sendSms(string $phone, string $message): bool
    {
        return $this->sendSmsInternal('sms', $phone, $message);
    }
    
    
    /**
     * Internal method to send an SMS message
     * @param string $type The type of notification (should be 'sms')
     * @param string $recipient The phone number to send to
     * @param string $message The message to send
     * @param array $context Additional context for logging
     * @return bool Whether the message was sent successfully
     */
    private function sendSmsInternal(string $type, string $recipient, string $message, array $context = []): bool
    {
        if (!$this->canHandle($type)) {
            $this->log('Неподдерживаемый тип уведомления', 'warning', [
                'type' => $type
            ]);
            return false;
        }

        if (!$this->validatePhoneNumber($recipient)) {
            $this->log('Неверный формат номера телефона', 'error', [
                'recipient' => $recipient
            ]);
            return false;
        }

        try {
            $this->log('Попытка отправки SMS', 'info', [
                'recipient' => $recipient,
                'message_length' => mb_strlen($message),
                'context' => $context
            ]);
            
            $response = $this->httpClient->createRequest()
                ->setMethod('POST')
                ->setUrl($this->apiUrl)
                ->setData([
                    'send' => $message,
                    'to' => $recipient,
                    'apikey' => $this->apiKey,
                    'format' => 'json',
                ])
                ->send();
            
            if ($response->isOk) {
                $data = $response->data;
                
                if (isset($data['error'])) {
                    $errorMessage = $data['error']['description_ru'] ?? 'Неизвестная ошибка';
                    $this->log('Ошибка API SMS', 'error', [
                        'error' => $errorMessage,
                        'recipient' => $recipient,
                        'response' => $data
                    ]);
                    return false;
                }
                
                $this->log('SMS успешно отправлено', 'info', [
                    'recipient' => $recipient,
                    'response' => $data
                ]);
                return true;
            }
            
            return false;
        } catch (Exception $e) {
            $this->log('SMS sending exception: ' . $e->getMessage(), 'error');
            return false;
        }
    }

    private function validatePhoneNumber(string $phone): bool
    {
        $phone = preg_replace('/[^0-9+]/', '', $phone);

        return (bool)preg_match('/^\+7\d{10}$/', $phone);
    }

    protected function log(string $message, string $level = 'info', array $context = []): void
    {
        $this->logger->$level($message, array_merge([
            'service' => 'sms',
            'type' => $this->type
        ], $context));
    }

    /**
     * @inheritdoc
     */
    public function sendBulk(string $type, array $recipients, string $message, array $context = []): array
    {
        $results = [];
        foreach ($recipients as $recipient) {
            $results[$recipient] = $this->sendSmsInternal($type, $recipient, $message, $context);
        }
        return $results;
    }
    
    /**
     * Sends multiple SMS messages (implements SmsServiceInterface)
     * @param array $phones Array of phone numbers to send to
     * @param string $message The message to send
     * @return array Results for each phone number
     */
    public function sendBulkSms(array $phones, string $message): array
    {
        $results = [];
        foreach ($phones as $phone) {
            $results[$phone] = $this->sendSmsInternal('sms', $phone, $message);
        }
        return $results;
    }
}
