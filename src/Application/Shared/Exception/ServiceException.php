<?php

require_once 'src/Application/Shared/Exception/AppDomainException.php';

/**
 * Exception thrown when application service operations fail.
 * Used for service-level errors like repository failures, external service issues, etc.
 */
class ServiceException extends AppDomainException
{
    public function __construct(string $message = "Service operation failed", array $errors = [], int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $errors, $code, $previous);
    }
}