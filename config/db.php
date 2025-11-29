<?php

return [
    'class' => 'yii\db\Connection',
    'dsn' => getenv('DB_DSN') ?: 'mysql:host=mysql;dbname=book_catalog',
    'username' => getenv('DB_USERNAME') ?: 'book_user',
    'password' => getenv('DB_PASSWORD') ?: 'book_password',
    'charset' => 'utf8mb4',

    // Schema cache options (for production environment)
    'enableSchemaCache' => !YII_DEBUG,
    'schemaCacheDuration' => 3600,
    'schemaCache' => 'cache',
];
