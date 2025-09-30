<?php

namespace Src\Application\Shared;

/**
 * Response formatter interface
 */
interface ResponseFormatterInterface
{
    /**
     * Format response
     *
     * @param mixed $data
     * @param int $statusCode
     * @return mixed
     */
    public function format($data, int $statusCode = 200);
}

/**
 * Web response formatter
 */
class WebResponseFormatter implements ResponseFormatterInterface
{
    /**
     * Format response for web (HTML)
     *
     * @param mixed $data
     * @param int $statusCode
     * @return mixed
     */
    public function format($data, int $statusCode = 200)
    {
        if (!headers_sent()) {
            http_response_code($statusCode);
        }
        return $data; // Return data as is for view rendering
    }
}

/**
 * API response formatter
 */
class ApiResponseFormatter implements ResponseFormatterInterface
{
    /**
     * Format response for API (JSON)
     *
     * @param mixed $data
     * @param int $statusCode
     * @return string
     */
    public function format($data, int $statusCode = 200): string
    {
        if (!headers_sent()) {
            http_response_code($statusCode);
            header('Content-Type: application/json');
        }
        return json_encode($data);
    }
}

/**
 * Response formatter factory
 */
class ResponseFormatter
{
    /**
     * Get appropriate formatter based on request
     *
     * @return ResponseFormatterInterface
     */
    public static function getFormatter(): ResponseFormatterInterface
    {
        if (self::isApiRequest()) {
            return new ApiResponseFormatter();
        }
        return new WebResponseFormatter();
    }

    /**
     * Check if request is API request
     *
     * @return bool
     */
    private static function isApiRequest(): bool
    {
        return isset($_SERVER['HTTP_ACCEPT']) &&
               strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false;
    }
}