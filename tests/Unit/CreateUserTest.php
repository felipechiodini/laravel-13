<?php

use App\Application\CreateUserInput;

test('create user successfully', function () {
    $dataLayer = Mockery::mock(\App\Application\CreateUserDataLayer::class);

    $dataLayer->shouldReceive('store')
        ->once();

    $input = new CreateUserInput(
        name: 'John Doe',
        email: 'k4Lb0@test.com',
        password: 'password123'
    );

    $useCase = new \App\Application\CreateUser(
        createUserDataLayer: $dataLayer,
    );

    $output = $useCase->execute($input);

    expect($output->success)->toBeTrue();
    expect($output->message)->toBe('User created successfully.');
});
