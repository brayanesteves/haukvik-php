<?php

interface EventDispatcherInterface {
    public function dispatch(DomainEvent $event): void;
    public function addListener(string $eventName, callable $listener): void;
}

class EventDispatcher implements EventDispatcherInterface {
    private array $listeners = [];

    public function dispatch(DomainEvent $event): void {
        $eventName = $event->getEventName();
        if (isset($this->listeners[$eventName])) {
            foreach ($this->listeners[$eventName] as $listener) {
                $listener($event);
            }
        }
    }

    public function addListener(string $eventName, callable $listener): void {
        if (!isset($this->listeners[$eventName])) {
            $this->listeners[$eventName] = [];
        }
        $this->listeners[$eventName][] = $listener;
    }
}