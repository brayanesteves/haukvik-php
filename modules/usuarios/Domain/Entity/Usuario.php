<?php

require_once 'src/Domain/Shared/Entity/Entity.php';
require_once 'modules/usuarios/Domain/ValueObject/Email.php';
require_once 'modules/usuarios/Domain/ValueObject/Password.php';
require_once 'modules/usuarios/Domain/Event/UsuarioCreated.php';
require_once 'modules/usuarios/Domain/Event/UsuarioPasswordChanged.php';
require_once 'modules/usuarios/Domain/Event/UsuarioProfileUpdated.php';
require_once 'src/Application/Shared/Exception/AppDomainException.php';

class Usuario extends Entity {
    private Email $email;
    private Password $password;
    private string $nombre;
    private string $apellido;
    private int $rolId;

    public function __construct($id, Email $email, Password $password, string $nombre, string $apellido, int $rolId) {
        parent::__construct($id);
        $this->email = $email;
        $this->password = $password;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->rolId = $rolId;

        $this->ensureInvariants();

        if ($id === null) {
            $this->addDomainEvent(new UsuarioCreated($this->id, $this->email->getValue()));
        }
    }

    public function getEmail(): Email { return $this->email; }
    public function getPassword(): Password { return $this->password; }
    public function getNombre(): string { return $this->nombre; }
    public function getApellido(): string { return $this->apellido; }
    public function getRolId(): int { return $this->rolId; }

    public function changePassword(string $newPassword): void {
        if (empty($newPassword)) {
            throw new AppDomainException('Password cannot be empty');
        }
        if (strlen($newPassword) < 8) {
            throw new AppDomainException('Password must be at least 8 characters long');
        }

        $this->password = new Password($newPassword);
        $this->markAsModified();
        $this->addDomainEvent(new UsuarioPasswordChanged($this->id));
    }

    public function updateProfile(string $nombre, string $apellido): void {
        $changes = [];

        if ($this->nombre !== $nombre) {
            $changes['nombre'] = ['old' => $this->nombre, 'new' => $nombre];
            $this->nombre = $nombre;
        }

        if ($this->apellido !== $apellido) {
            $changes['apellido'] = ['old' => $this->apellido, 'new' => $apellido];
            $this->apellido = $apellido;
        }

        if (!empty($changes)) {
            $this->markAsModified();
            $this->addDomainEvent(new UsuarioProfileUpdated($this->id, $changes));
        }
    }

    public function changeEmail(Email $newEmail): void {
        if ($this->email->equals($newEmail)) {
            return;
        }

        $this->email = $newEmail;
        $this->markAsModified();
        // Note: Email change might require verification, but for now just update
    }

    public function verifyPassword(string $plainPassword): bool {
        return $this->password->verify($plainPassword);
    }

    public function getFullName(): string {
        return trim($this->nombre . ' ' . $this->apellido);
    }

    public function isAdmin(): bool {
        return $this->rolId === 1; // Assuming 1 is admin role
    }

    private function ensureInvariants(): void {
        if (empty($this->nombre)) {
            throw new AppDomainException('Nombre cannot be empty');
        }
        if (empty($this->apellido)) {
            throw new AppDomainException('Apellido cannot be empty');
        }
        if ($this->rolId < 1) {
            throw new AppDomainException('Invalid role ID');
        }
    }
}