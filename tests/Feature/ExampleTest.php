<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

pest()->use(RefreshDatabase::class);

test('test create user', function () {
    $input = [
        'name' => 'John Doe',
        'email' => 'k4Lb0@example.com',
        'password' => 'password123',
    ];

    $response = $this->post('/api/user', $input);

    $response->assertStatus(201);
});
