<?php

require_once 'src/Application/Shared/Service/LoggerInterface.php';
require_once 'src/Application/Shared/Service/TransactionManagerInterface.php';

class MigrationService {
    private LoggerInterface $logger;
    private TransactionManagerInterface $transactionManager;
    private bool $dualWriteEnabled = false;
    private bool $readFromNewSystem = false;

    public function __construct(
        LoggerInterface $logger,
        TransactionManagerInterface $transactionManager
    ) {
        $this->logger = $logger;
        $this->transactionManager = $transactionManager;
    }

    public function enableDualWrite(): void {
        $this->dualWriteEnabled = true;
        $this->logger->info('Dual-write migration enabled');
    }

    public function disableDualWrite(): void {
        $this->dualWriteEnabled = false;
        $this->logger->info('Dual-write migration disabled');
    }

    public function switchToNewSystem(): void {
        $this->readFromNewSystem = true;
        $this->logger->info('Switched to reading from new system');
    }

    public function isDualWriteEnabled(): bool {
        return $this->dualWriteEnabled;
    }

    public function isReadingFromNewSystem(): bool {
        return $this->readFromNewSystem;
    }

    public function migrateEntity(callable $legacySave, callable $newSave, mixed $entity): void {
        $this->transactionManager->beginTransaction();

        try {
            // Always write to legacy system
            $legacySave($entity);

            if ($this->dualWriteEnabled) {
                // Also write to new system
                $newSave($entity);
                $this->logger->info('Entity migrated with dual-write', [
                    'entity_type' => get_class($entity),
                    'entity_id' => method_exists($entity, 'getId') ? $entity->getId() : null
                ]);
            }

            $this->transactionManager->commit();
        } catch (Exception $e) {
            $this->transactionManager->rollback();
            $this->logger->error('Migration failed', [
                'error' => $e->getMessage(),
                'entity_type' => get_class($entity)
            ]);
            throw $e;
        }
    }

    public function getMigrationStatus(): array {
        return [
            'dual_write_enabled' => $this->dualWriteEnabled,
            'reading_from_new_system' => $this->readFromNewSystem,
            'migration_phase' => $this->getCurrentPhase()
        ];
    }

    private function getCurrentPhase(): string {
        if (!$this->dualWriteEnabled && !$this->readFromNewSystem) {
            return 'legacy_only';
        }
        if ($this->dualWriteEnabled && !$this->readFromNewSystem) {
            return 'dual_write';
        }
        if ($this->dualWriteEnabled && $this->readFromNewSystem) {
            return 'new_system_primary';
        }
        return 'unknown';
    }

    public function validateMigrationData(mixed $legacyData, mixed $newData): bool {
        // Basic validation - can be extended
        if ($legacyData === null && $newData === null) {
            return true;
        }
        if ($legacyData === null || $newData === null) {
            return false;
        }

        // For entities, compare key properties
        if (method_exists($legacyData, 'getId') && method_exists($newData, 'getId')) {
            return $legacyData->getId() === $newData->getId();
        }

        return true; // Default to valid if can't compare
    }
}