<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    User::truncate(); // clear users table before each test
});

/**
 * register successfully
 */
test('user can register successfully', function () {
    $response = $this->postJson('/api/v1/register', [
        'name' => 'Kathy',
        'email' => 'kathy@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);

    $response
        ->assertStatus(201)
        ->assertJsonPath('message', 'User successfully created')
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'token',
                'user' => ['id', 'name', 'email'],
            ]
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'kathy@example.com',
    ]);
});

/**
 * register fails with invalid email
 */
test('user cannot register with mismatched passwords', function () {
    $response = $this->postJson('/api/v1/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'wrongpass',
    ]);

    $response
        ->assertStatus(401)
        ->assertJsonPath('message', 'Registration details error');
});

/**
 * login successfully
 */
test('user can login successfully', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => Hash::make('secret123'),
    ]);

    $response = $this->postJson('/api/v1/login', [
        'email' => 'test@example.com',
        'password' => 'secret123',
    ]);

    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'Login successful')
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'token',
                'user' => ['id', 'name', 'email'],
            ]
        ]);
});

/**
 * login fails with wrong password
 */
test('user cannot login with wrong password', function () {
    $user = User::factory()->create([
        'email' => 'test@example.com',
        'password' => Hash::make('secret123'),
    ]);

    $response = $this->postJson('/api/v1/login', [
        'email' => 'test@example.com',
        'password' => 'wrongpassword',
    ]);

    $response
        ->assertStatus(401)
        ->assertJsonPath('message', 'Invalid credentials');
});

/**
 * unauthenticated user cannot login
 */
test('authenticated user can access profile', function () {
    $user = User::factory()->create();
    $token = $user->createToken('MyAppToken')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/profile');

    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'User profile request successful')
        ->assertJsonPath('data.user.email', $user->email);
});

/**
 * unauthenticated user cannot access profile
 */
test('guest cannot access profile', function () {
    $response = $this->getJson('/api/v1/profile');

    $response->assertStatus(401);
});

/**
 * authenticated user can logout successfully
 */
test('authenticated user can logout successfully', function () {
    $user = User::factory()->create();
    $token = $user->createToken('MyAppToken')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->postJson('/api/v1/logout');

    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'Logout successful');
});
