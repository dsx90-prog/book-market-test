<?php

declare(strict_types=1);

namespace app\exceptions;

class BookException extends \RuntimeException
{
    public function __construct(string $message = "", int $code = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }

    public static function notFound(int $id): self
    {
        return new self(sprintf('Book with ID %d not found', $id));
    }

    public static function saveFailed(string $message = 'Failed to save book'): self
    {
        return new self($message);
    }

    public static function deleteFailed(string $message = 'Failed to delete book'): self
    {
        return new self($message);
    }
}
