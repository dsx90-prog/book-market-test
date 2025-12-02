<?php

declare(strict_types=1);

namespace app\services;

use app\interfaces\SmsServiceInterface;
use Exception;
use yii\httpclient\Client;
use Yii;

final class SmsNotificationService implements SmsServiceInterface
{
    private string $apiKey;
    private string $apiUrl = 'https://smspilot.ru/api.php';
    
    public function __construct(?string $apiKey = null)
    {
        $this->apiKey = $apiKey ?? 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ';
    }

    public function sendSms(string $phone, string $message): bool
    {
        try {
            $client = new Client();
            
            $response = $client->createRequest()
                ->setMethod('POST')
                ->setUrl($this->apiUrl)
                ->setData([
                    'send' => $message,
                    'to' => $phone,
                    'apikey' => $this->apiKey,
                    'format' => 'json',
                ])
                ->send();
            
            if ($response->isOk) {
                $data = $response->data;
                
                if (isset($data['error'])) {
                    Yii::error('SMS API Error: ' . $data['error']['description_ru']);
                    return false;
                }
                
                Yii::info("SMS sent to {$phone}: {$message}");
                return true;
            }
            
            return false;
        } catch (Exception $e) {
            Yii::error('SMS sending exception: ' . $e->getMessage());
            return false;
        }
    }

    public function sendBulkSms(array $phones, string $message): array
    {
        $results = [];
        
        foreach ($phones as $phone) {
            $results[$phone] = $this->sendSms($phone, $message);
        }
        
        return $results;
    }

    public function canHandle(string $type): bool
    {
        return true;
    }

    public function send(string $type, string $recipient, string $message, array $context = []): bool
    {
        // TODO: Implement send() method.
    }

    public function sendBulk(string $type, array $recipients, string $message, array $context = []): array
    {
        // TODO: Implement sendBulk() method.
    }
}



