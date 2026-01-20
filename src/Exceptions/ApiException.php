<?php

declare(strict_types=1);

namespace Payted\Exceptions;

/**
 * Exception thrown when API returns an error (500+).
 */
class ApiException extends PaytedException
{
    public function __construct(string $message, int $statusCode = 500, ?\Throwable $previous = null)
    {
        parent::__construct($message, 'API_ERROR', $statusCode, [], $previous);
    }
}
