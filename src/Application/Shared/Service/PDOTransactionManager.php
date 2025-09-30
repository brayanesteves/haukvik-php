<?php

require_once 'src/Application/Shared/Service/TransactionManagerInterface.php';

/**
 * PDO-based transaction manager implementation.
 * Manages database transactions using PDO connections.
 */
class PDOTransactionManager implements TransactionManagerInterface
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function beginTransaction(): void
    {
        $this->pdo->beginTransaction();
    }

    public function commit(): void
    {
        $this->pdo->commit();
    }

    public function rollback(): void
    {
        $this->pdo->rollBack();
    }

    public function executeInTransaction(callable $operation)
    {
        $this->beginTransaction();

        try {
            $result = $operation();
            $this->commit();
            return $result;
        } catch (Exception $e) {
            $this->rollback();
            throw $e;
        }
    }
}