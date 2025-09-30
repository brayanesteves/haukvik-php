<?php

require_once 'src/Domain/Shared/Event/DomainEvent.php';

class PostDeleted extends DomainEvent {
    public function __construct(int $postId) {
        parent::__construct([
            'postId' => $postId
        ]);
    }

    public function getEventName(): string {
        return 'post.deleted';
    }
}