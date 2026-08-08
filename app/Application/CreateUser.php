<?php

namespace App\Application;

use App\Domain\User;

class CreateUser
{
    public function __construct(
        private CreateUserDataLayer $createUserDataLayer
    ) {
    }

    public function execute(CreateUserInput $input): CreateUserOutput
    {
        $user = User::fromArray([
            'name' => $input->name,
            'email' => $input->email,
            'password' => $input->password
        ]);

        $this->createUserDataLayer->store($user);

        return new CreateUserOutput(
            success: true,
            message: 'User created successfully.'
        );
    }
}
