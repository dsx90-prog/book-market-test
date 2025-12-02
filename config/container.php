<?php

declare(strict_types=1);

use app\models\AuthorSearch;
use app\models\SubscriptionSearch;
use yii\di\Container;
use app\interfaces\BookRepositoryInterface;
use app\interfaces\AuthorRepositoryInterface;
use app\interfaces\SubscriptionRepositoryInterface;
use app\interfaces\FileStorageInterface;
use app\interfaces\SmsServiceInterface;
use app\interfaces\LoggerInterface;
use app\repositories\BookRepository;
use app\repositories\AuthorRepository;
use app\repositories\SubscriptionRepository;
use app\services\FileStorageService;
use app\services\NotificationManager;
use app\services\Logger;
use app\services\notifications\SmsNotificationService as NewSmsNotificationService;
use app\services\notifications\EmailNotificationService;
use app\services\BookService;
use app\services\AuthorService;
use app\services\SubscriptionService;
use yii\mail\MailerInterface;
use yii\httpclient\Client;

$container = new Container();

$container->setSingleton(BookRepositoryInterface::class, function ($container) {
    return new BookRepository(
        searchModel: new \app\models\BookSearch(),
    );
});
$container->setSingleton(AuthorRepositoryInterface::class, function ($container) {
    return new AuthorRepository(
        searchModel: new AuthorSearch(),
    );
});
$container->setSingleton(SubscriptionRepositoryInterface::class,
    function ($container) {
        return new SubscriptionRepository(
            searchModel: new SubscriptionSearch(),
        );
    }
);

$container->setSingleton(FileStorageInterface::class, FileStorageService::class);

$container->setSingleton(LoggerInterface::class, function ($container) {
    return new Logger('application');
});

$container->setSingleton(MailerInterface::class, function() {
    return Yii::$app->mailer;
});

$container->setSingleton(Client::class, function () {
    return new Client([
        'transport' => 'yii\httpclient\CurlTransport',
        'requestConfig' => [
            'options' => [
                'timeout' => 30,
                'sslVerifyPeer' => true,
                'sslVerifyPeerName' => true,
            ],
        ],
    ]);
});

$container->setSingleton('smsNotificationService', function ($container) {
    return new NewSmsNotificationService(
        apiKey: Yii::$app->params['smsApiKey'] ?? '',
        logger: $container->get(LoggerInterface::class),
        httpClient: $container->get(Client::class),
        apiUrl: Yii::$app->params['smsApiUrl'] ?? 'https://smspilot.ru/api.php'
    );
});

$container->setSingleton(EmailNotificationService::class, function ($container) {
    return new EmailNotificationService(
        mailer: $container->get(MailerInterface::class),
        logger: $container->get(LoggerInterface::class)
    );
});

$container->setSingleton(NotificationManager::class, function ($container) {
    return new NotificationManager([
        $container->get('smsNotificationService'),
        $container->get(EmailNotificationService::class),
    ]);
});

if ($container->has(SmsServiceInterface::class)) {
    $container->set(SmsServiceInterface::class, $container->get('smsNotificationService'));
}

$container->setSingleton(\app\interfaces\FileStorageInterface::class, function ($container) {
    return new \app\services\storage\FileStorageAdapter(
        fileStorageService: new \app\services\FileStorageService()
    );
});

$container->setSingleton('smsNotification', function ($container) {
    return new NewSmsNotificationService(
        apiKey: Yii::$app->params['smsApiKey'] ?? '',
        logger: $container->get(LoggerInterface::class),
        httpClient: $container->get(Client::class),
        apiUrl: Yii::$app->params['smsApiUrl'] ?? 'https://smspilot.ru/api.php'
    );
});

$container->setSingleton('emailNotification', function ($container) {
    return new EmailNotificationService(
        mailer: $container->get(MailerInterface::class),
        logger: $container->get(LoggerInterface::class)
    );
});

$container->setSingleton(NotificationManager::class, function ($container) {
    return new NotificationManager([
        $container->get('smsNotification'),
        $container->get('emailNotification'),
    ]);
});

$container->setSingleton(SmsServiceInterface::class, function ($container) {
    return $container->get('smsNotification');
});

$container->setSingleton(BookService::class, function ($container) {
    return new BookService(
        bookRepository: $container->get(BookRepositoryInterface::class),
        fileStorage: $container->get(\app\interfaces\FileStorageInterface::class),
        queue: $container->get(\yii\queue\db\Queue::class),
        smsService: $container->get('smsNotificationService'),
    );
});

$container->setSingleton(AuthorService::class, function ($container) {
    return new AuthorService(
        authorRepository: $container->get(AuthorRepositoryInterface::class)
    );
});

$container->setSingleton(SubscriptionService::class, function ($container) {
    return new SubscriptionService(
        subscriptionRepository: $container->get(SubscriptionRepositoryInterface::class)
    );
});

Yii::$container = $container;

return $container;



