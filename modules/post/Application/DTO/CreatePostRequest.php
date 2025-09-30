<?php

require_once 'modules/usuarios/Application/DTO/BaseDTO.php';

/**
 * DTO for post creation requests.
 * Contains the data required to create a new post.
 */
class CreatePostRequest extends BaseDTO
{
    public readonly string $title;
    public readonly string $content;
    public readonly ?string $image;

    public function __construct(string $title, string $content, ?string $image = null)
    {
        $this->title = $title;
        $this->content = $content;
        $this->image = $image;
    }
}