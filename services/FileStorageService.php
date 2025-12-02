<?php

declare(strict_types=1);

namespace app\services;

use app\interfaces\FileStorageAdapterInterface;
use app\services\storage\LocalFileStorageAdapter;
use app\services\storage\S3FileStorageAdapter;
use Yii;
use yii\base\InvalidConfigException;

class FileStorageService implements FileStorageAdapterInterface
{
    private FileStorageAdapterInterface $adapter;

    /**
     * @throws InvalidConfigException
     */
    public function __construct()
    {
        $storageType = Yii::$app->params['fileStorage']['type'] ?? 'local';
        
        switch ($storageType) {
            case 's3':
                $this->adapter = $this->createS3Adapter();
                break;
            case 'local':
            default:
                $this->adapter = $this->createLocalAdapter();
                break;
        }
    }

    public function upload($file, string $category): ?string
    {
        return $this->adapter->upload($file, $category);
    }

    public function delete(string $filename, string $category): bool
    {
        return $this->adapter->delete($filename, $category);
    }

    public function getUrl(string $filename, string $category): string
    {
        return $this->adapter->getUrl($filename, $category);
    }

    public function exists(string $filename, string $category): bool
    {
        return $this->adapter->exists($filename, $category);
    }

    /**
     * @throws InvalidConfigException
     */
    private function createLocalAdapter(): LocalFileStorageAdapter
    {
        $config = Yii::$app->params['fileStorage']['local'] ?? [
            'basePath' => '@webroot/uploads',
            'baseUrl' => '@web/uploads',
        ];

        if (!isset($config['basePath'], $config['baseUrl'])) {
            throw new InvalidConfigException('Local storage configuration is incomplete');
        }

        return new LocalFileStorageAdapter(
            $config['basePath'],
            $config['baseUrl']
        );
    }

    /**
     * @throws InvalidConfigException
     */
    private function createS3Adapter(): S3FileStorageAdapter
    {
        $config = Yii::$app->params['fileStorage']['s3'] ?? [];
        
        $required = ['key', 'secret', 'region', 'bucket'];
        foreach ($required as $param) {
            if (!isset($config[$param])) {
                throw new InvalidConfigException("Missing required S3 configuration: $param");
            }
        }

        return new S3FileStorageAdapter(
            $config['key'],
            $config['secret'],
            $config['region'],
            $config['bucket'],
            $config['basePath'] ?? '',
            $config['endpoint'] ?? null,
            $config['usePathStyleEndpoint'] ?? false
        );
    }
}

