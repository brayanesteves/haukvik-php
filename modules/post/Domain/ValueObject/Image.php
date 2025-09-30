<?php

class Image {
    private string $path;

    public function __construct(string $path) {
        if (!empty($path) && !preg_match('/^[a-zA-Z0-9_\-\.\/]+$/', $path)) {
            throw new InvalidArgumentException("Invalid image path format");
        }
        $this->path = $path;
    }

    public function getPath(): string {
        return $this->path;
    }

    public function isEmpty(): bool {
        return empty($this->path);
    }

    public function equals(Image $other): bool {
        return $this->path === $other->path;
    }
}