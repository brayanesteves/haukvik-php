<?php

namespace Src\Application\Shared\Service;

/**
 * Interface for logging operations.
 * Provides methods for logging different levels of messages.
 */
interface LoggerInterface
{
    public const LEVEL_DEBUG = 'debug';
    public const LEVEL_INFO = 'info';
    public const LEVEL_WARNING = 'warning';
    public const LEVEL_ERROR = 'error';
    public const LEVEL_CRITICAL = 'critical';

    /**
     * Logs a debug message.
     *
     * @param string $message The message to log
     * @param array $context Additional context data
     */
    public function debug(string $message, array $context = []): void;

    /**
     * Logs an info message.
     *
     * @param string $message The message to log
     * @param array $context Additional context data
     */
    public function info(string $message, array $context = []): void;

    /**
     * Logs a warning message.
     *
     * @param string $message The message to log
     * @param array $context Additional context data
     */
    public function warning(string $message, array $context = []): void;

    /**
     * Logs an error message.
     *
     * @param string $message The message to log
     * @param array $context Additional context data
     */
    public function error(string $message, array $context = []): void;

    /**
     * Logs a critical message.
     *
     * @param string $message The message to log
     * @param array $context Additional context data
     */
    public function critical(string $message, array $context = []): void;

    /**
     * Logs a message with specified level.
     *
     * @param string $level The log level
     * @param string $message The message to log
     * @param array $context Additional context data
     */
    public function log(string $level, string $message, array $context = []): void;
}