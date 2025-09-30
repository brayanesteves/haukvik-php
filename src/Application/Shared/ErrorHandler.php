<?php

namespace Src\Application\Shared;

use Src\Application\Shared\Exception\AppDomainException;
use Src\Application\Shared\Exception\ValidationException;
use Src\Application\Shared\Exception\ServiceException;
use Src\Application\Shared\Service\LoggerInterface;

/**
 * Central error handler
 */
class ErrorHandler
{
    private LoggerInterface $logger;
    private ResponseFormatterInterface $formatter;

    public function __construct(LoggerInterface $logger, ResponseFormatterInterface $formatter)
    {
        $this->logger = $logger;
        $this->formatter = $formatter;
    }

    /**
     * Handle exception
     *
     * @param \Throwable $exception
     * @return mixed
     */
    public function handle(\Throwable $exception)
    {
        $this->logger->error('Exception: ' . $exception->getMessage(), [
            'file' => $exception->getFile(),
            'line' => $exception->getLine(),
            'trace' => $exception->getTraceAsString()
        ]);

        if ($exception instanceof ValidationException) {
            return $this->handleValidationException($exception);
        }

        if ($exception instanceof AppDomainException) {
            return $this->handleDomainException($exception);
        }

        if ($exception instanceof ServiceException) {
            return $this->handleServiceException($exception);
        }

        return $this->handleGenericException($exception);
    }

    /**
     * Handle validation exception
     *
     * @param ValidationException $exception
     * @return mixed
     */
    private function handleValidationException(ValidationException $exception)
    {
        $data = [
            'success' => false,
            'message' => 'Validation failed',
            'errors' => $exception->getErrors()
        ];

        return $this->formatter->format($data, 400);
    }

    /**
     * Handle domain exception
     *
     * @param AppDomainException $exception
     * @return mixed
     */
    private function handleDomainException(AppDomainException $exception)
    {
        $data = [
            'success' => false,
            'message' => $exception->getMessage()
        ];

        return $this->formatter->format($data, 400);
    }

    /**
     * Handle service exception
     *
     * @param ServiceException $exception
     * @return mixed
     */
    private function handleServiceException(ServiceException $exception)
    {
        $data = [
            'success' => false,
            'message' => 'Service error occurred'
        ];

        return $this->formatter->format($data, 500);
    }

    /**
     * Handle generic exception
     *
     * @param \Throwable $exception
     * @return mixed
     */
    private function handleGenericException(\Throwable $exception)
    {
        $data = [
            'success' => false,
            'message' => 'An unexpected error occurred'
        ];

        return $this->formatter->format($data, 500);
    }
}