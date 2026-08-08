<?php

namespace App\Domain;

class Email
{
    public function __construct(
        private string $localPart,
        private string $domain
    ) {
        if (! filter_var($this->__toString(), FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException('Invalid email address');
        }
    }

    public function __toString(): string
    {
        return sprintf('%s@%s', $this->localPart, $this->domain);
    }

    public static function fromString(string $email): self
    {
        [$localPart, $domain] = explode('@', $email);

        return new self($localPart, $domain);
    }
}
