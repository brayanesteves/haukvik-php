<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for post deletion requests.
 * Contains the data required to delete a post.
 */
class DeletePostRequest extends BaseDTO
{
    public readonly int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}