<?php

require_once 'modules/usuarios/Application/DTO/UsuarioResponse.php';

/**
 * ViewModel for user profile rendering.
 * Transforms UsuarioResponse DTO into view-friendly data structures.
 */
class UserProfileViewModel
{
    private array $user;

    public function __construct(UsuarioResponse $userResponse)
    {
        $this->user = [
            'id' => $userResponse->id,
            'email' => $userResponse->email,
            'nombre' => $userResponse->nombre,
            'apellido' => $userResponse->apellido,
            'rolId' => $userResponse->rolId,
            'fullName' => $userResponse->nombre . ' ' . $userResponse->apellido,
            'editUrl' => BASE_URL . 'usuarios/editar/' . $userResponse->id,
        ];
    }

    public function getUser(): array
    {
        return $this->user;
    }

    public function getFullName(): string
    {
        return $this->user['fullName'];
    }

    public function getEmail(): string
    {
        return $this->user['email'];
    }
}