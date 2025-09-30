<?php

abstract class DomainEvent {
    protected DateTime $occurredOn;
    protected array $eventData;

    public function __construct(array $eventData = []) {
        $this->occurredOn = new DateTime();
        $this->eventData = $eventData;
    }

    public function getOccurredOn(): DateTime {
        return $this->occurredOn;
    }

    public function getEventData(): array {
        return $this->eventData;
    }

    abstract public function getEventName(): string;
}