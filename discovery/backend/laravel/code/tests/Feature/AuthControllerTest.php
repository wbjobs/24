<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns a token and user when registering', function () {
    $response = $this->postJson('/register', [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email']]);

    expect($response->json('token'))->not->toBeEmpty();
});

it('returns the same response shape for register and login', function () {
    $payload = [
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'password' => 'password123',
    ];

    $register = $this->postJson('/register', $payload)->assertStatus(201);

    $login = $this->postJson('/login', [
        'email' => 'jane@example.com',
        'password' => 'password123',
    ])->assertStatus(200);

    expect(array_keys($register->json()))
        ->toEqualCanonicalizing(array_keys($login->json()));
});
