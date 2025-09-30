<?php

require_once 'src/Domain/Shared/Event/DomainEvent.php';

abstract class Entity {
    protected $id;
    protected $createdAt;
    protected $updatedAt;
    protected array $domainEvents = [];

    public function __construct($id = null) {
        $this->id = $id;
        $this->createdAt = new DateTime();
        $this->updatedAt = new DateTime();
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }
    public function getCreatedAt() { return $this->createdAt; }
    public function getUpdatedAt() { return $this->updatedAt; }

    protected function markAsModified() {
        $this->updatedAt = new DateTime();
    }

    protected function addDomainEvent(DomainEvent $event): void {
        $this->domainEvents[] = $event;
    }

    public function getDomainEvents(): array {
        return $this->domainEvents;
    }

    public function clearDomainEvents(): void {
        $this->domainEvents = [];
    }
}