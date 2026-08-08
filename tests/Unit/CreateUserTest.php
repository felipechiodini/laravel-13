<?php

use App\Application\CreateUser;
use App\Application\CreateUserDataLayer;
use App\Application\CreateUserInput;

test('test create user object', function () {
    $user = new CreateUserInput(
        name: 'John Doe',
        email: 'k4Lb0@example.com',
        password: 'password123'
    );

    expect($user->name)->toBe('John Doe');
    expect($user->email)->toBe('k4Lb0@example.com');
    expect($user->password)->toBe('password123');
});

test('create user successfully', function () {
    $dataLayer = Mockery::mock(CreateUserDataLayer::class);

    $dataLayer->shouldReceive('store')
        ->once();

    $input = new CreateUserInput(
        name: 'John Doe',
        email: 'k4Lb0@test.com',
        password: 'password123'
    );

    $useCase = new CreateUser(
        createUserDataLayer: $dataLayer,
    );

    $output = $useCase->execute($input);

    expect($output->success)->toBeTrue();
    expect($output->message)->toBe('User created successfully.');
});
