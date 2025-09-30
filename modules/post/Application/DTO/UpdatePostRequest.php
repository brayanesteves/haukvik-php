<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for post update requests.
 * Contains the data for updating an existing post.
 */
class UpdatePostRequest extends BaseDTO
{
    public readonly int $id;
    public readonly ?string $title;
    public readonly ?string $content;
    public readonly ?string $image;

    public function __construct(int $id, ?string $title = null, ?string $content = null, ?string $image = null)
    {
        $this->id = $id;
        $this->title = $title;
        $this->content = $content;
        $this->image = $image;
    }
}