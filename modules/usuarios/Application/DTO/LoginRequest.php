<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for user login requests.
 * Contains the credentials required for authentication.
 */
class LoginRequest extends BaseDTO
{
    public readonly string $email;
    public readonly string $password;

    public function __construct(string $email, string $password)
    {
        $this->email = $email;
        $this->password = $password;
    }
}