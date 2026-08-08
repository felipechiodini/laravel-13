<?php

namespace App\Http\Controllers;

use App\Application\CreateUser;
use App\Application\CreateUserInput;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final class CreateUserController
{
    public function __construct(
        private Request $request,
        private Response $response,
        private CreateUser $createUser
    ) {
    }

    /**
     * @return Response
     */
    public function __invoke(): Response
    {
        $this->request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|min:8'
        ]);

        $input = new CreateUserInput(
            name: $this->request->input('name'),
            email: $this->request->input('email'),
            password: $this->request->input('password')
        );

        $output = $this->createUser->execute(
            input: $input
        );

        return $this->response->setContent($output->message)
            ->setStatusCode(201);
    }
}
