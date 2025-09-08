<?php

use App\Models\Joke;

beforeEach(function () {
    Joke::truncate();
});

test('retrieve all jokes', function () {
    // Arrange
    $jokes = Joke::factory(5)->create();

    // Act
    $response = $this->getJson('/api/' . API_VER . '/jokes');

    // Assert
    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'Jokes retrieved')
        ->assertJsonPath('success', true)
        ->assertJsonCount(5, 'data');
});

test('retrieve one joke', function () {
    // Arrange
    $joke = Joke::factory()->create();

    // Act
    $response = $this->getJson('/api/' . API_VER . '/jokes/' . $joke->id);

    // Assert
    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'Joke retrieved')
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.0.id', $joke->id)
        ->assertJsonPath('data.0.title', $joke->title);
});

test('create a joke', function () {
    // Arrange
    $payload = [
        'title'   => 'Funny Joke',
        'content' => 'Why did the chicken cross the road?',
        'user_id' => 1, // Assuming user with ID 1 exists
    ];

    // Act
    $response = $this->postJson('/api/' . API_VER . '/jokes', $payload);

    // Assert
    $response
        ->assertStatus(201)
        ->assertJsonPath('message', 'Joke created')
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.title', 'Funny Joke');
});

test('update a joke', function () {
    // Arrange
    $joke = Joke::factory()->create();

    $payload = [
        'title' => 'Updated Joke Title',
    ];

    // Act
    $response = $this->putJson('/api/' . API_VER . '/jokes/' . $joke->id, $payload);

    // Assert
    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'Joke updated')
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.title', 'Updated Joke Title');
});

test('delete a joke (soft delete)', function () {
    // Arrange
    $joke = Joke::factory()->create();

    // Act
    $response = $this->deleteJson('/api/' . API_VER . '/jokes/' . $joke->id);

    // Assert
    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'Joke deleted')
        ->assertJsonPath('success', true);

    expect(Joke::withTrashed()->find($joke->id))->not->toBeNull();
});

test('show trashed jokes', function () {
    // Arrange
    $joke = Joke::factory()->create();
    $joke->delete();

    // Act
    $response = $this->getJson('/api/' . API_VER . '/jokes/trash');

    // Assert
    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'Trashed jokes retrieved')
        ->assertJsonPath('success', true)
        ->assertJsonCount(1, 'data');
});

test('recover a soft deleted joke', function () {
    // Arrange
    $joke = Joke::factory()->create();
    $joke->delete();

    // Act
    $response = $this->postJson('/api/' . API_VER . '/jokes/recover/' . $joke->id);

    // Assert
    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'Joke recovered')
        ->assertJsonPath('success', true);

    expect(Joke::find($joke->id))->not->toBeNull();
});

test('remove one joke permanently', function () {
    // Arrange
    $joke = Joke::factory()->create();
    $joke->delete();

    // Act
    $response = $this->deleteJson('/api/' . API_VER . '/jokes/remove/' . $joke->id);

    // Assert
    $response
        ->assertStatus(200)
        ->assertJsonPath('message', 'Joke permanently deleted')
        ->assertJsonPath('success', true);

    expect(Joke::withTrashed()->find($joke->id))->toBeNull();
});
