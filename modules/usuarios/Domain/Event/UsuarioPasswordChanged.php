<?php

require_once 'src/Domain/Shared/Event/DomainEvent.php';

class UsuarioPasswordChanged extends DomainEvent {
    public function __construct(int $usuarioId) {
        parent::__construct([
            'usuarioId' => $usuarioId
        ]);
    }

    public function getEventName(): string {
        return 'usuario.password_changed';
    }
}