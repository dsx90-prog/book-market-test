<?php

return [
    'bsVersion' => '5.x',
    'adminEmail' => 'admin@example.com',
    'senderEmail' => 'noreply@example.com',
    'senderName' => 'Example.com mailer',
    'smsApiKey' => getenv('SMS_API_KEY') ?: 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ',

    'fileStorage' => [
        'type' => getenv('FILE_STORAGE_TYPE') ?: 'local',

        'local' => [
            'basePath' => '@webroot/uploads',
            'baseUrl' => '@web/uploads',
        ],

        's3' => [
            'key' => getenv('AWS_ACCESS_KEY_ID') ?: '',
            'secret' => getenv('AWS_SECRET_ACCESS_KEY') ?: '',
            'region' => getenv('AWS_DEFAULT_REGION') ?: 'us-east-1',
            'bucket' => getenv('AWS_BUCKET') ?: 'your-bucket-name',
            'basePath' => 'book-covers', // optional folder within the bucket
            'endpoint' => getenv('AWS_ENDPOINT') ?: null, // for non-AWS S3 compatible services
            'usePathStyleEndpoint' => (bool)(getenv('AWS_USE_PATH_STYLE_ENDPOINT') ?: false),
        ],
    ],
];
