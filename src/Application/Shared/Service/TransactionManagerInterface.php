<?php

/**
 * Interface for managing database transactions.
 * Provides methods to begin, commit, and rollback transactions.
 */
interface TransactionManagerInterface
{
    /**
     * Begins a new transaction.
     */
    public function beginTransaction(): void;

    /**
     * Commits the current transaction.
     */
    public function commit(): void;

    /**
     * Rolls back the current transaction.
     */
    public function rollback(): void;

    /**
     * Executes a callable within a transaction.
     * Automatically commits on success, rolls back on exception.
     *
     * @param callable $operation The operation to execute
     * @return mixed The result of the operation
     * @throws Exception If the operation fails
     */
    public function executeInTransaction(callable $operation);
}