<?php

require_once 'src/Domain/Shared/Event/DomainEvent.php';

class UsuarioProfileUpdated extends DomainEvent {
    public function __construct(int $usuarioId, array $changes) {
        parent::__construct([
            'usuarioId' => $usuarioId,
            'changes' => $changes
        ]);
    }

    public function getEventName(): string {
        return 'usuario.profile_updated';
    }
}