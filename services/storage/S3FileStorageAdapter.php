<?php

declare(strict_types=1);

namespace app\services\storage;

use app\interfaces\FileStorageAdapterInterface;
use Aws\S3\S3Client;
use Yii;
use yii\web\UploadedFile;

class S3FileStorageAdapter implements FileStorageAdapterInterface
{
    private S3Client $s3Client;
    private string $bucket;
    private string $basePath;
    private string $baseUrl;
    private array $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
    private int $maxFileSize = 10 * 1024 * 1024; // 10MB

    public function __construct(
        string $key,
        string $secret,
        string $region,
        string $bucket,
        string $basePath = '',
        string $endpoint = null,
        bool $usePathStyleEndpoint = false
    ) {
        $config = [
            'version' => 'latest',
            'region' => $region,
            'credentials' => [
                'key' => $key,
                'secret' => $secret,
            ],
            'use_path_style_endpoint' => $usePathStyleEndpoint,
        ];

        if ($endpoint !== null) {
            $config['endpoint'] = $endpoint;
        }

        $this->s3Client = new S3Client($config);
        $this->bucket = $bucket;
        $this->basePath = trim($basePath, '/');
        $this->baseUrl = sprintf('https://%s.s3.%s.amazonaws.com', $bucket, $region);
        
        if ($this->basePath !== '') {
            $this->baseUrl .= '/' . $this->basePath;
        }
    }

    public function upload(UploadedFile $file, string $category): ?string
    {
        if (!$this->validate($file)) {
            return null;
        }

        $filename = $this->generateFilename($file);
        $key = $this->getFileKey($filename, $category);

        try {
            $result = $this->s3Client->putObject([
                'Bucket' => $this->bucket,
                'Key' => $key,
                'Body' => file_get_contents($file->tempName),
                'ContentType' => $file->type,
                'ACL' => 'public-read',
            ]);

            return $filename;
        } catch (\Exception $e) {
            Yii::error('S3 upload failed: ' . $e->getMessage());
            return null;
        }
    }

    public function delete(string $filename, string $category): bool
    {
        $key = $this->getFileKey($filename, $category);

        try {
            $this->s3Client->deleteObject([
                'Bucket' => $this->bucket,
                'Key' => $key,
            ]);
            return true;
        } catch (\Exception $e) {
            Yii::error('S3 delete failed: ' . $e->getMessage());
            return false;
        }
    }

    public function getUrl(string $filename, string $category): string
    {
        $key = $this->getFileKey($filename, $category);
        return "{$this->baseUrl}/$key";
    }

    public function exists(string $filename, string $category): bool
    {
        $key = $this->getFileKey($filename, $category);
        
        try {
            return $this->s3Client->doesObjectExist($this->bucket, $key);
        } catch (\Exception $e) {
            Yii::error('S3 exists check failed: ' . $e->getMessage());
            return false;
        }
    }

    private function getFileKey(string $filename, string $category): string
    {
        $path = trim("$this->basePath/$category", '/');
        return "$path/$filename";
    }

    private function generateFilename(UploadedFile $file): string
    {
        return uniqid() . '.' . $file->getExtension();
    }

    private function validate(UploadedFile $file): bool
    {
        if ($file->size > $this->maxFileSize) {
            Yii::warning("File size exceeds maximum allowed size: {$file->size} bytes");
            return false;
        }

        $extension = strtolower($file->getExtension());
        if (!in_array($extension, $this->allowedExtensions, true)) {
            Yii::warning("File extension not allowed: $extension");
            return false;
        }

        return true;
    }
}
