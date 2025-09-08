<?php

use App\Models\User;
use App\Models\Joke;
use App\Models\Vote;

beforeEach(function () {
    //clear tables before each test
    User::truncate();
    Joke::truncate();
    Vote::truncate();

    // create and login a user
    $this->user = User::factory()->create();
    $this->actingAs($this->user);

    // create a joke
    $this->joke = Joke::factory()->create();
});

test('user can like a joke', function () {
    $response = $this->postJson('/api/' . API_VER . '/jokes/' . $this->joke->id . '/like');

    $response->assertStatus(200)
        ->assertJsonPath('message', 'Vote updated')
        ->assertJsonPath('previous_vote', 0)
        ->assertJsonPath('current_vote', 1)
        ->assertJsonPath('likes', 1)
        ->assertJsonPath('dislikes', 0);

    expect(Vote::count())->toBe(1);
    expect($this->joke->votes()->first()->vote)->toBe(1);
});

test('user can dislike a joke', function () {
    $response = $this->postJson('/api/' . API_VER . '/jokes/' . $this->joke->id . '/dislike');

    $response->assertStatus(200)
        ->assertJsonPath('previous_vote', 0)
        ->assertJsonPath('current_vote', -1)
        ->assertJsonPath('likes', 0)
        ->assertJsonPath('dislikes', 1);
});

test('user can update vote from like to dislike', function () {
    // like first
    $this->postJson('/api/' . API_VER . '/jokes/' . $this->joke->id . '/like');

    // then dislike
    $response = $this->postJson('/api/' . API_VER . '/jokes/' . $this->joke->id . '/dislike');

    $response->assertStatus(200)
        ->assertJsonPath('previous_vote', 1)
        ->assertJsonPath('current_vote', -1)
        ->assertJsonPath('likes', 0)
        ->assertJsonPath('dislikes', 1);

    expect(Vote::count())->toBe(1); // still one vote record
});

test('user can update vote from dislike to like', function () {
    
    $this->postJson('/api/' . API_VER . '/jokes/' . $this->joke->id . '/dislike');

    
    $response = $this->postJson('/api/' . API_VER . '/jokes/' . $this->joke->id . '/like');

    $response->assertStatus(200)
        ->assertJsonPath('previous_vote', -1)
        ->assertJsonPath('current_vote', 1)
        ->assertJsonPath('likes', 1)
        ->assertJsonPath('dislikes', 0);

    expect(Vote::count())->toBe(1);
});
