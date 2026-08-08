<?php

namespace App\Application;

class CreateUserInput
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    ) {
    }
}
