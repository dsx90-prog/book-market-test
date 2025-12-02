<?php

declare(strict_types=1);

namespace app\services\storage;

use app\interfaces\FileStorageInterface;
use app\services\FileStorageService;
use yii\web\UploadedFile;

class FileStorageAdapter implements FileStorageInterface
{
    public function __construct(
        private FileStorageService $fileStorageService
    ) {
    }

    public function upload(UploadedFile $file, string $directory): ?string
    {
        return $this->fileStorageService->upload($file, $directory);
    }

    public function delete(string $filename, string $directory): bool
    {
        return $this->fileStorageService->delete($filename, $directory);
    }

    public function getUrl(string $filename, string $directory): string
    {
        return $this->fileStorageService->getUrl($filename, $directory);
    }
}
