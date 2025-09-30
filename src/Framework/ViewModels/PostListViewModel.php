<?php

require_once 'modules/post/Application/DTO/PostResponse.php';

/**
 * ViewModel for post list rendering.
 * Transforms PostResponse DTOs into view-friendly data structures.
 */
class PostListViewModel
{
    private array $posts;

    public function __construct(array $postResponses)
    {
        $this->posts = array_map(function (PostResponse $response) {
            return [
                'id' => $response->id,
                'title' => $response->title,
                'content' => $response->content,
                'image' => $response->image,
                'url' => BASE_URL . 'post/editar/' . $response->id,
            ];
        }, $postResponses);
    }

    public function getPosts(): array
    {
        return $this->posts;
    }

    public function isEmpty(): bool
    {
        return empty($this->posts);
    }

    public function getCount(): int
    {
        return count($this->posts);
    }
}