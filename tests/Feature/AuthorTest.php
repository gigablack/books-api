<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('author can be created with valid data', function () {
    $author = Author::create([
        'name' => 'Gabriel García Márquez',
        'bio' => 'Colombian novelist, short-story writer, screenwriter, and journalist.',
        'birth_date' => '1927-03-06',
    ]);

    expect($author->name)->toBe('Gabriel García Márquez');
    expect((int) $author->books_count)->toBe(0);
    $this->assertDatabaseHas('authors', [
        'name' => 'Gabriel García Márquez',
    ]);
});

test('can list all authors', function () {
    Author::create(['name' => 'Author 1']);
    Author::create(['name' => 'Author 2']);

    $response = $this->getJson('/api/authors');

    $response->assertStatus(200)
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'name', 'bio', 'birth_date', 'books_count'],
            ],
            'links',
            'meta',
        ]);
});

test('can view single author', function () {
    $author = Author::create([
        'name' => 'Gabriel García Márquez',
        'bio' => 'Some bio',
    ]);

    $response = $this->getJson("/api/authors/{$author->id}");

    $response->assertStatus(200)
        ->assertJson([
            'data' => [
                'id' => $author->id,
                'name' => 'Gabriel García Márquez',
                'bio' => 'Some bio',
            ],
        ]);
});

test('returns 404 for non-existent author', function () {
    $response = $this->getJson('/api/authors/999');

    $response->assertStatus(404);
});

test('authenticated user can create author', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->postJson('/api/authors', [
            'name' => 'Isabel Allende',
            'bio' => 'Chilean writer.',
            'birth_date' => '1942-08-02',
        ]);

    $response->assertStatus(201)
        ->assertJson([
            'data' => [
                'name' => 'Isabel Allende',
                'bio' => 'Chilean writer.',
            ],
        ]);

    $this->assertDatabaseHas('authors', ['name' => 'Isabel Allende']);
});

test('unauthenticated user cannot create author', function () {
    $response = $this->postJson('/api/authors', [
        'name' => 'Isabel Allende',
    ]);

    $response->assertStatus(401);
});

test('cannot create author without name', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->postJson('/api/authors', [
            'bio' => 'Chilean writer.',
        ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['name']);
});

test('authenticated user can update author', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);
    $author = Author::create(['name' => 'Old Name']);

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->putJson("/api/authors/{$author->id}", [
            'name' => 'New Name',
        ]);

    $response->assertStatus(200)
        ->assertJson([
            'data' => [
                'name' => 'New Name',
            ],
        ]);

    $this->assertDatabaseHas('authors', ['name' => 'New Name']);
});

test('unauthenticated user cannot update author', function () {
    $author = Author::create(['name' => 'Old Name']);

    $response = $this->putJson("/api/authors/{$author->id}", [
        'name' => 'New Name',
    ]);

    $response->assertStatus(401);
});

test('authenticated user can delete author', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);
    $author = Author::create(['name' => 'To Be Deleted']);

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->deleteJson("/api/authors/{$author->id}");

    $response->assertStatus(204);

    $this->assertDatabaseMissing('authors', ['id' => $author->id]);
});

test('deleting author deletes their books', function () {
    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create(['title' => 'Author Book', 'author_id' => $author->id]);

    $author->delete();

    $this->assertDatabaseMissing('books', ['id' => $book->id]);
});

test('author name is required', function () {
    expect(fn () => Author::create([
        'bio' => 'Some bio',
    ]))->toThrow(\Illuminate\Database\QueryException::class);
});
