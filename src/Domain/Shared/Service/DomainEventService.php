<?php

require_once 'src/Domain/Shared/Event/EventDispatcher.php';

class DomainEventService {
    private EventDispatcher $eventDispatcher;

    public function __construct(EventDispatcher $eventDispatcher) {
        $this->eventDispatcher = $eventDispatcher;
    }

    public function dispatchEventsForEntity(Entity $entity): void {
        foreach ($entity->getDomainEvents() as $event) {
            $this->eventDispatcher->dispatch($event);
        }
        $entity->clearDomainEvents();
    }
}