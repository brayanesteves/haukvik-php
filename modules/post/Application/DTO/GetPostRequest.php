<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for post retrieval requests.
 */
class GetPostRequest extends BaseDTO
{
    public readonly int $id;

    public function __construct(int $id)
    {
        $this->id = $id;
    }
}