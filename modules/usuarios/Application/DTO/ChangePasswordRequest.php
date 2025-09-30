<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for password change requests.
 * Contains the data required to change a user's password.
 */
class ChangePasswordRequest extends BaseDTO
{
    public readonly int $userId;
    public readonly string $currentPassword;
    public readonly string $newPassword;

    public function __construct(int $userId, string $currentPassword, string $newPassword)
    {
        $this->userId = $userId;
        $this->currentPassword = $currentPassword;
        $this->newPassword = $newPassword;
    }
}