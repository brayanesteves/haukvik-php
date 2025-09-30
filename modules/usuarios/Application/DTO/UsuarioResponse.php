<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for user response data.
 * Contains user information returned from application services.
 */
class UsuarioResponse extends BaseDTO
{
    public readonly int $id;
    public readonly string $email;
    public readonly string $nombre;
    public readonly string $apellido;
    public readonly int $rolId;

    public function __construct(int $id, string $email, string $nombre, string $apellido, int $rolId)
    {
        $this->id = $id;
        $this->email = $email;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->rolId = $rolId;
    }
}