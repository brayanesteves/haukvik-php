<?php

class Content {
    private string $value;

    public function __construct(string $content) {
        if (empty(trim($content))) {
            throw new InvalidArgumentException("Content cannot be empty");
        }
        $this->value = $content;
    }

    public function getValue(): string {
        return $this->value;
    }

    public function equals(Content $other): bool {
        return $this->value === $other->value;
    }
}