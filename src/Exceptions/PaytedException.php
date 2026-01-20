<?php

declare(strict_types=1);

namespace Payted\Exceptions;

use Exception;

/**
 * Base exception for all Payted SDK errors.
 */
class PaytedException extends Exception
{
    protected string $errorCode;

    /** @var array<string, mixed> */
    protected array $details;

    /**
     * @param string $message
     * @param string $errorCode
     * @param int $statusCode
     * @param array<string, mixed> $details
     * @param \Throwable|null $previous
     */
    public function __construct(
        string $message,
        string $errorCode = 'PAYTED_ERROR',
        int $statusCode = 0,
        array $details = [],
        ?\Throwable $previous = null
    ) {
        parent::__construct($message, $statusCode, $previous);
        $this->errorCode = $errorCode;
        $this->details = $details;
    }

    /**
     * Get the error code.
     *
     * @return string
     */
    public function getErrorCode(): string
    {
        return $this->errorCode;
    }

    /**
     * Get additional error details.
     *
     * @return array<string, mixed>
     */
    public function getDetails(): array
    {
        return $this->details;
    }

    /**
     * Get HTTP status code.
     *
     * @return int
     */
    public function getStatusCode(): int
    {
        return $this->getCode();
    }
}
