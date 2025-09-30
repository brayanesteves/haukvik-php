<?php

class Title {
    private string $value;

    public function __construct(string $title) {
        if (empty(trim($title))) {
            throw new InvalidArgumentException("Title cannot be empty");
        }
        if (strlen($title) > 255) {
            throw new InvalidArgumentException("Title cannot exceed 255 characters");
        }
        $this->value = $title;
    }

    public function getValue(): string {
        return $this->value;
    }

    public function equals(Title $other): bool {
        return $this->value === $other->value;
    }
}