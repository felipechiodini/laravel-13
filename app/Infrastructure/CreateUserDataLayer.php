<?php

namespace App\Infrastructure;

use App\Application\CreateUserDataLayer as ApplicationCreateUserDataLayer;
use App\Domain\User;
use Illuminate\Database\Connection;
use Override;

class CreateUserDataLayer implements ApplicationCreateUserDataLayer
{
    public function __construct(
        private Connection $connection
    ) {
    }

    #[Override]
    public function store(User $user): void
    {
        $this->connection->table('users')
            ->insert([
                'name' => $user->name,
                'email' => $user->email,
                'password' => $user->password,
            ]);
    }
}
