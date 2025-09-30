<?php

class Password {
    private string $hashedValue;

    public function __construct(string $plainPassword) {
        $this->hashedValue = password_hash($plainPassword, PASSWORD_DEFAULT);
    }

    public function getHashedValue(): string {
        return $this->hashedValue;
    }

    public function verify(string $plainPassword): bool {
        return password_verify($plainPassword, $this->hashedValue);
    }

    public static function createFromHash(string $hashedValue): self {
        $instance = new self('');
        $instance->hashedValue = $hashedValue;
        return $instance;
    }
}