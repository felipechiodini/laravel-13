<?php

namespace App\Application;

class CreateUserOutput
{
    public function __construct(
        public bool $success,
        public string $message
    ) {
    }
}
