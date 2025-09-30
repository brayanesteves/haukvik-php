<?php

require_once 'src/Domain/Shared/Event/DomainEvent.php';

class PostCreated extends DomainEvent {
    public function __construct(?int $postId, string $title) {
        parent::__construct([
            'postId' => $postId,
            'title' => $title
        ]);
    }

    public function getEventName(): string {
        return 'post.created';
    }
}