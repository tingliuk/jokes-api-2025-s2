<?php

use \App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

const API_VER = 'v2';

uses(RefreshDatabase::class);

test('retrieve all categories', function () {
    // Arrange
    $categories = Category::factory(5)->create();

    $data = [
        'message' => "Categories retrieved",
        'success' => true,
        'data' => $categories->toArray(),
    ];

    // Act
    $response = $this->getJson('/api/' . API_VER . '/categories');

    // Assert
    $response
        ->assertStatus(200)
        ->assertJsonCount(5, 'data')
        ->assertJson($data);
});

test('retrieve one category', function () {
    // Arrange
    $categories = Category::factory(1)->create();

    $data = [
        'message' => "Category retrieved",
        'success' => true,
        'data' => $categories->toArray(),
    ];

    // Act
    $response = $this->getJson('/api/' . API_VER . '/categories/1');

    // Assert
    $response
        ->assertStatus(200)
        ->assertJson($data)
        ->assertJsonCount(1, 'data');
});


test('return error on missing category', function () {
    // Arrange
    $categories = Category::factory(1)->create();

    $data = [
        'message' => "Category not found",
        'success' => false,
        'data' => [],
    ];

    // Act
    $response = $this->getJson('/api/' . API_VER . '/categories/9999');

    // Assert
    $response
        ->assertStatus(404)
        ->assertJson($data)
        ->assertJsonCount(0, 'data');
});


test('create a new category', function () {
    // Arrange
    $data = [
        'title' => 'Fake Category',
        'description' => 'Fake Category Description',
    ];

    $dataResponse = [
        'message' => "Category created",
        'success' => true,
        'data' => $data
    ];

    // Act
    $response = $this->postJson('/api/' . API_VER . '/categories', $data);

    // Assert
    $response
        ->assertStatus(201)
        ->assertJson($dataResponse)
        ->assertJsonCount(5, 'data');
});


test('create category with title and description errors', function () {
    $data = [
        'title' => '',
        'description' => '1234',
    ];

    $response = $this->postJson('/api/' . API_VER . '/categories', $data);

    // 422 Unprocessable Entity
    // The HTTP 422 Unprocessable Entity status code means that while the server was able to interpret
    // the request sent, it is still not able to process it. The major issue here is when a server is
    // capable of interpreting a request, understanding its message, format, and structure, but still
    // cannot process due to some logical error.
    $response
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'title',
            'description'
        ]);
});

test('create category title too short error', function () {
    $data = [
        'title' => '',
    ];

    $response = $this->postJson('/api/' . API_VER . '/categories', $data);

    $response
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'title',
        ]);
});

test('create category description too short error', function () {
    $data = [
        'title' => 'This is a test category',
        'description' =>'short' // The description is too short
    ];

    $response = $this->postJson('/api/' . API_VER . '/categories', $data);

    $response
        ->assertStatus(422)
        ->assertJsonValidationErrors([
            'description',
        ]);
});


test('update category successfully', function () {
    $category = Category::factory()->create(['title' => 'Old Title']);

    $data = ['title' => 'New Title', 'description' => 'Updated description'];

    $response = $this->putJson('/api/' . API_VER . '/categories/' . $category->id, $data);

    $response
        ->assertStatus(200)
        ->assertJsonFragment(['title' => 'New Title']);

    $this->assertDatabaseHas('categories', ['title' => 'New Title']);
});

test('update category with validation errors', function () {
    $category = Category::factory()->create();

    $data = ['title' => '', 'description' => 'short'];

    $response = $this->putJson('/api/' . API_VER . '/categories/' . $category->id, $data);

    $response
        ->assertStatus(422)
        ->assertJsonValidationErrors(['title', 'description']);
});

test('delete category successfully', function () {
    $category = Category::factory()->create();

    $response = $this->deleteJson('/api/' . API_VER . '/categories/' . $category->id);

    $response
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'Category deleted']);

    $this->assertSoftDeleted('categories', ['id' => $category->id]);
});

test('delete category fails when not found', function () {
    $response = $this->deleteJson('/api/' . API_VER . '/categories/9999');

    $response
        ->assertStatus(404)
        ->assertJsonFragment(['message' => 'Category not found']);
});

test('retrieve trashed categories', function () {
    $category = Category::factory()->create();
    $category->delete(); // soft delete

    $response = $this->getJson('/api/' . API_VER . '/categories-trash');

    $response
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'Trashed categories retrieved'])
        ->assertJsonCount(1, 'data');
});

test('recover all trashed categories', function () {
    $categories = Category::factory(3)->create();
    Category::query()->delete(); // soft delete all

    $response = $this->postJson('/api/' . API_VER . '/categories-recover-all');

    $response
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'All categories recovered']);

    $this->assertDatabaseCount('categories', 3);
});

test('remove all trashed categories', function () {
    $categories = Category::factory(2)->create();
    Category::query()->delete();

    $response = $this->deleteJson('/api/' . API_VER . '/categories-remove-all');

    $response
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'All trashed categories removed permanently']);

    $this->assertDatabaseCount('categories', 0);
});

test('recover one trashed category successfully', function () {
    $category = Category::factory()->create();
    $category->delete();

    $response = $this->postJson('/api/' . API_VER . '/categories-recover/' . $category->id);

    $response
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'Category recovered']);

    $this->assertDatabaseHas('categories', ['id' => $category->id, 'deleted_at' => null]);
});

test('recover one category fails if not in trash', function () {
    $category = Category::factory()->create();

    $response = $this->postJson('/api/' . API_VER . '/categories-recover/' . $category->id);

    $response
        ->assertStatus(404)
        ->assertJsonFragment(['message' => 'Category not found in trash']);
});

test('remove one trashed category successfully', function () {
    $category = Category::factory()->create();
    $category->delete();

    $response = $this->deleteJson('/api/' . API_VER . '/categories-remove/' . $category->id);

    $response
        ->assertStatus(200)
        ->assertJsonFragment(['message' => 'Category removed permanently']);

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

test('remove one category fails if not in trash', function () {
    $category = Category::factory()->create();

    $response = $this->deleteJson('/api/' . API_VER . '/categories-remove/' . $category->id);

    $response
        ->assertStatus(404)
        ->assertJsonFragment(['message' => 'Category not found in trash']);
});
