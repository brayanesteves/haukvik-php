<?php

/**
 * Base exception for domain-related errors.
 * Thrown when business rules are violated or domain constraints are not met.
 */
class AppDomainException extends Exception
{
    protected $errors = [];

    public function __construct(string $message = "", array $errors = [], int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
        $this->errors = $errors;
    }

    public function getErrors(): array
    {
        return $this->errors;
    }
}