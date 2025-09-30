<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for post response data.
 * Contains post information returned from application services.
 */
class PostResponse extends BaseDTO
{
    public readonly int $id;
    public readonly string $title;
    public readonly string $content;
    public readonly ?string $image;

    public function __construct(int $id, string $title, string $content, ?string $image)
    {
        $this->id = $id;
        $this->title = $title;
        $this->content = $content;
        $this->image = $image;
    }
}