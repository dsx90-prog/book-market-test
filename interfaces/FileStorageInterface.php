<?php

declare(strict_types=1);

namespace app\interfaces;

use yii\web\UploadedFile;

interface FileStorageInterface
{
    public function upload(UploadedFile $file, string $directory): ?string;
    public function delete(string $filename, string $directory): bool;
    public function getUrl(string $filename, string $directory): string;
}



