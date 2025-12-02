<?php

declare(strict_types=1);

namespace app\services\storage;

use app\interfaces\FileStorageAdapterInterface;
use Yii;
use yii\web\UploadedFile;

class LocalFileStorageAdapter implements FileStorageAdapterInterface
{
    private string $basePath;
    private string $baseUrl;
    private array $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx'];
    private int $maxFileSize = 10 * 1024 * 1024; // 10MB

    public function __construct(string $basePath, string $baseUrl)
    {
        $this->basePath = rtrim(Yii::getAlias($basePath), '/');
        $this->baseUrl = rtrim(Yii::getAlias($baseUrl), '/');
        
        if (!is_dir($this->basePath)) {
            mkdir($this->basePath, 0777, true);
        }
    }

    public function upload(UploadedFile $file, string $category): ?string
    {
        if (!$this->validate($file)) {
            return null;
        }

        $filename = $this->generateFilename($file);
        $path = $this->getStoragePath($category);
        $filepath = "$path/$filename";

        if (!is_dir($path)) {
            mkdir($path, 0777, true);
        }

        if ($file->saveAs($filepath)) {
            return $filename;
        }

        return null;
    }

    public function delete(string $filename, string $category): bool
    {
        $filepath = $this->getFilePath($filename, $category);
        
        if (file_exists($filepath)) {
            return unlink($filepath);
        }
        
        return false;
    }

    public function getUrl(string $filename, string $category): string
    {
        return "{$this->baseUrl}/$category/$filename";
    }

    public function exists(string $filename, string $category): bool
    {
        return file_exists($this->getFilePath($filename, $category));
    }

    private function getStoragePath(string $category): string
    {
        return "{$this->basePath}/$category";
    }

    private function getFilePath(string $filename, string $category): string
    {
        return "{$this->getStoragePath($category)}/$filename";
    }

    private function generateFilename(UploadedFile $file): string
    {
        $extension = $file->extension;
        return uniqid() . '.' . $extension;
    }

    private function validate(UploadedFile $file): bool
    {
        if ($file->size > $this->maxFileSize) {
            Yii::warning("File size exceeds maximum allowed size: {$file->size} bytes");
            return false;
        }

        $extension = strtolower($file->extension);
        if (!in_array($extension, $this->allowedExtensions, true)) {
            Yii::warning("File extension not allowed: $extension");
            return false;
        }

        return true;
    }
}
