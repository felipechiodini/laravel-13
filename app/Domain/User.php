<?php

namespace App\Domain;

class User
{
    public function __construct(
        public ?int $id,
        public string $name,
        public Email $email,
        public string $password
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['id'] ?? null,
            $data['name'],
            Email::fromString($data['email']),
            $data['password']
        );
    }
}
