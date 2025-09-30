<?php

/**
 * Base class for Data Transfer Objects (DTOs) in the Application layer.
 * Provides common functionality for consistency across DTOs.
 */
abstract class BaseDTO
{
    /**
     * Converts the DTO to an associative array.
     * Useful for serialization or passing to views.
     */
    public function toArray(): array
    {
        return get_object_vars($this);
    }
}