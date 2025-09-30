<?php

require_once 'src/Domain/Shared/Event/DomainEvent.php';

class UsuarioCreated extends DomainEvent {
    public function __construct(int $usuarioId, string $email) {
        parent::__construct([
            'usuarioId' => $usuarioId,
            'email' => $email
        ]);
    }

    public function getEventName(): string {
        return 'usuario.created';
    }
}