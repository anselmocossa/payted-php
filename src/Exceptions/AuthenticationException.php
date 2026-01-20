<?php

declare(strict_types=1);

namespace Payted\Exceptions;

/**
 * Exception thrown when API authentication fails (401).
 */
class AuthenticationException extends PaytedException
{
    public function __construct(string $message = 'Authentication failed. Check your API token.')
    {
        parent::__construct($message, 'AUTHENTICATION_ERROR', 401);
    }
}
