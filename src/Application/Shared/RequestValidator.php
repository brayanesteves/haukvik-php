<?php

namespace Src\Application\Shared;

use Src\Application\Shared\Exception\ValidationException;

/**
 * Request validator interface
 */
interface RequestValidatorInterface
{
    /**
     * Validate request data
     *
     * @param array $data
     * @throws ValidationException
     */
    public function validate(array $data): void;

    /**
     * Get validation rules
     *
     * @return array
     */
    public function getRules(): array;
}

/**
 * Base request validator
 */
abstract class RequestValidator implements RequestValidatorInterface
{
    protected array $rules = [];
    protected array $errors = [];

    /**
     * Validate request data
     *
     * @param array $data
     * @throws ValidationException
     */
    public function validate(array $data): void
    {
        $this->errors = [];

        foreach ($this->rules as $field => $rule) {
            $value = $data[$field] ?? null;
            $this->validateField($field, $value, $rule);
        }

        if (!empty($this->errors)) {
            throw new ValidationException('Validation failed', $this->errors);
        }
    }

    /**
     * Get validation rules
     *
     * @return array
     */
    public function getRules(): array
    {
        return $this->rules;
    }

    /**
     * Validate a single field
     *
     * @param string $field
     * @param mixed $value
     * @param array $rule
     */
    protected function validateField(string $field, $value, array $rule): void
    {
        if (isset($rule['required']) && $rule['required'] && (is_null($value) || $value === '')) {
            $this->errors[$field][] = 'Field is required';
            return;
        }

        if (is_null($value) || $value === '') {
            return; // Skip further validation if empty and not required
        }

        if (isset($rule['type'])) {
            switch ($rule['type']) {
                case 'email':
                    if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $this->errors[$field][] = 'Invalid email format';
                    }
                    break;
                case 'int':
                    if (!is_numeric($value) || (int)$value != $value) {
                        $this->errors[$field][] = 'Must be an integer';
                    }
                    break;
                case 'string':
                    if (!is_string($value)) {
                        $this->errors[$field][] = 'Must be a string';
                    }
                    break;
            }
        }

        if (isset($rule['min_length']) && strlen($value) < $rule['min_length']) {
            $this->errors[$field][] = "Minimum length is {$rule['min_length']}";
        }

        if (isset($rule['max_length']) && strlen($value) > $rule['max_length']) {
            $this->errors[$field][] = "Maximum length is {$rule['max_length']}";
        }
    }
}