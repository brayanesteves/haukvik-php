<?php

require_once 'src/Application/Shared/Exception/AppDomainException.php';

/**
 * Exception thrown when validation fails.
 * Contains detailed validation errors for each field.
 */
class ValidationException extends AppDomainException
{
    public function __construct(array $errors = [], string $message = "Validation failed")
    {
        parent::__construct($message, $errors);
    }

    public function getFieldErrors(string $field): array
    {
        return $this->errors[$field] ?? [];
    }

    public function hasFieldErrors(string $field): bool
    {
        return isset($this->errors[$field]) && !empty($this->errors[$field]);
    }
}