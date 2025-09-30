<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for user update requests.
 * Contains the user ID and optional fields to update.
 */
class UpdateUsuarioRequest extends BaseDTO
{
    public readonly int $id;
    public readonly ?string $email;
    public readonly ?string $password;
    public readonly ?string $nombre;
    public readonly ?string $apellido;
    public readonly ?int $rolId;

    public function __construct(
        int $id,
        ?string $email = null,
        ?string $password = null,
        ?string $nombre = null,
        ?string $apellido = null,
        ?int $rolId = null
    ) {
        $this->id = $id;
        $this->email = $email;
        $this->password = $password;
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->rolId = $rolId;
    }
}