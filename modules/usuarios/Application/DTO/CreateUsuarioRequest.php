<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for user registration requests.
 * Contains the data required to create a new user.
 */
class CreateUsuarioRequest extends BaseDTO
{
    public readonly string $email;
    public readonly string $password;
    public readonly string $nombre;
    public readonly string $apellido;
    public readonly int $rolId;

    public function __construct(string $email, string $password, string $nombre, string $apellido, int $rolId = 2)
    {
        $this->email = $email;
        $this->password = $password;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->rolId = $rolId;
    }
}