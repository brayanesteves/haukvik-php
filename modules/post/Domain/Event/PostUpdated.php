<?php

require_once 'src/Domain/Shared/Event/DomainEvent.php';

class PostUpdated extends DomainEvent {
    public function __construct(int $postId, array $changes) {
        parent::__construct([
            'postId' => $postId,
            'changes' => $changes
        ]);
    }

    public function getEventName(): string {
        return 'post.updated';
    }
}