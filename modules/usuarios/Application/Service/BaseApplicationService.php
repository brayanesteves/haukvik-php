<?php

require_once 'src/Application/Shared/Service/LoggerInterface.php';
require_once 'src/Application/Shared/Service/TransactionManagerInterface.php';

/**
 * Base class for Application Services in the usuarios module.
 * Provides common functionality and ensures separation of concerns.
 * Application services orchestrate domain objects, handle transactions,
 * and convert between DTOs and domain objects.
 */
abstract class BaseApplicationService
{
    protected ?LoggerInterface $logger = null;
    protected ?TransactionManagerInterface $transactionManager = null;

    /**
     * Sets the logger for this service.
     *
     * @param LoggerInterface $logger
     */
    public function setLogger(LoggerInterface $logger): void
    {
        $this->logger = $logger;
    }

    /**
     * Sets the transaction manager for this service.
     *
     * @param TransactionManagerInterface $transactionManager
     */
    public function setTransactionManager(TransactionManagerInterface $transactionManager): void
    {
        $this->transactionManager = $transactionManager;
    }

    /**
     * Logs a message with the specified level.
     *
     * @param string $level
     * @param string $message
     * @param array $context
     */
    protected function log(string $level, string $message, array $context = []): void
    {
        if ($this->logger) {
            $this->logger->log($level, $message, $context);
        }
    }

    /**
     * Executes an operation within a transaction if transaction manager is available.
     *
     * @param callable $operation
     * @return mixed
     */
    protected function executeInTransaction(callable $operation)
    {
        if ($this->transactionManager) {
            return $this->transactionManager->executeInTransaction($operation);
        }

        return $operation();
    }
}