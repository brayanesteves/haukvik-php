<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for user profile retrieval requests.
 * Contains the identifier of the user to retrieve.
 */
class GetUsuarioRequest extends BaseDTO
{
    public readonly int $userId;

    public function __construct(int $userId)
    {
        $this->userId = $userId;
    }
}