<?php

declare(strict_types=1);

namespace Payted\Exceptions;

/**
 * Exception thrown when webhook validation fails.
 */
class WebhookException extends PaytedException
{
    public function __construct(string $message)
    {
        parent::__construct($message, 'WEBHOOK_ERROR', 400);
    }
}
