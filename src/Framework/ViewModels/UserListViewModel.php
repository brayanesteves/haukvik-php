<?php

require_once 'modules/usuarios/Application/DTO/UsuarioResponse.php';

/**
 * ViewModel for user list rendering.
 * Transforms UsuarioResponse DTOs into view-friendly data structures.
 */
class UserListViewModel
{
    private array $users;

    public function __construct(array $userResponses)
    {
        $this->users = array_map(function (UsuarioResponse $response) {
            return [
                'id' => $response->id,
                'usuario' => $response->email, // Assuming usuario is email
                'role' => $response->rolId, // Or map to role name
                'nombre' => $response->nombre,
                'apellido' => $response->apellido,
                'fullName' => $response->nombre . ' ' . $response->apellido,
                'permisosUrl' => BASE_URL . 'usuarios/index/permisos/' . $response->id,
            ];
        }, $userResponses);
    }

    public function getUsers(): array
    {
        return $this->users;
    }

    public function isEmpty(): bool
    {
        return empty($this->users);
    }

    public function getCount(): int
    {
        return count($this->users);
    }
}