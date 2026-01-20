<?php

declare(strict_types=1);

namespace Payted\Exceptions;

/**
 * Exception thrown when request validation fails (422).
 */
class ValidationException extends PaytedException
{
    /** @var array<string, array<string>> */
    private array $errors;

    /**
     * @param string $message
     * @param array<string, array<string>> $errors
     */
    public function __construct(string $message, array $errors = [])
    {
        parent::__construct($message, 'VALIDATION_ERROR', 422, ['errors' => $errors]);
        $this->errors = $errors;
    }

    /**
     * Get validation errors.
     *
     * @return array<string, array<string>>
     */
    public function getErrors(): array
    {
        return $this->errors;
    }

    /**
     * Check if a specific field has errors.
     *
     * @param string $field
     * @return bool
     */
    public function hasError(string $field): bool
    {
        return isset($this->errors[$field]);
    }

    /**
     * Get errors for a specific field.
     *
     * @param string $field
     * @return array<string>
     */
    public function getFieldErrors(string $field): array
    {
        return $this->errors[$field] ?? [];
    }
}
