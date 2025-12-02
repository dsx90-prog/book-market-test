<?php

declare(strict_types=1);

namespace app\interfaces;

use yii\web\UploadedFile;

interface FileStorageAdapterInterface
{
    /**
     * Uploads a file to the storage
     * @param UploadedFile $file The uploaded file
     * @param string $category The category/path where to store the file
     * @return string|null The generated filename or null on failure
     */
    public function upload(UploadedFile $file, string $category): ?string;
    
    /**
     * Deletes a file from the storage
     * @param string $filename The name of the file to delete
     * @param string $category The category/path of the file
     * @return bool True on success, false on failure
     */
    public function delete(string $filename, string $category): bool;
    
    /**
     * Gets the URL for accessing the file
     * @param string $filename The name of the file
     * @param string $category The category/path of the file
     * @return string The URL to access the file
     */
    public function getUrl(string $filename, string $category): string;
    
    /**
     * Checks if a file exists in the storage
     * @param string $filename The name of the file
     * @param string $category The category/path of the file
     * @return bool True if file exists, false otherwise
     */
    public function exists(string $filename, string $category): bool;
}
