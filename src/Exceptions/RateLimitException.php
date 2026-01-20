<?php

declare(strict_types=1);

namespace Payted\Exceptions;

/**
 * Exception thrown when rate limit is exceeded (429).
 */
class RateLimitException extends PaytedException
{
    private int $retryAfter;

    public function __construct(string $message = 'Rate limit exceeded', int $retryAfter = 60)
    {
        parent::__construct($message, 'RATE_LIMIT_ERROR', 429, ['retry_after' => $retryAfter]);
        $this->retryAfter = $retryAfter;
    }

    /**
     * Get the number of seconds to wait before retrying.
     *
     * @return int
     */
    public function getRetryAfter(): int
    {
        return $this->retryAfter;
    }
}
