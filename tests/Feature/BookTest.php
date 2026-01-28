<?php

use App\Models\Author;
use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('book can be created with valid data', function () {
    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create([
        'title' => 'Book Title',
        'description' => 'Book Description',
        'author_id' => $author->id,
    ]);

    expect($book->title)->toBe('Book Title');
    expect($book->author_id)->toBe($author->id);
    $this->assertDatabaseHas('books', [
        'title' => 'Book Title',
    ]);
});

test('book belongs to author', function () {
    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create([
        'title' => 'Book Title',
        'author_id' => $author->id,
    ]);

    expect($book->author->id)->toBe($author->id);
    expect($book->author->name)->toBe('Author Name');
});

test('author has many books', function () {
    $author = Author::create(['name' => 'Author Name']);
    $book1 = Book::create(['title' => 'Book 1', 'author_id' => $author->id]);
    $book2 = Book::create(['title' => 'Book 2', 'author_id' => $author->id]);

    expect($author->books)->toHaveCount(2);
    expect($author->books->first()->title)->toBe('Book 1');
});

test('can list all books', function () {
    $author = Author::create(['name' => 'Author Name']);
    Book::create(['title' => 'Book 1', 'author_id' => $author->id]);
    Book::create(['title' => 'Book 2', 'author_id' => $author->id]);

    $response = $this->getJson('/api/books');

    $response->assertStatus(200)
        ->assertJsonCount(2, 'data')
        ->assertJsonStructure([
            'data' => [
                '*' => ['id', 'title', 'description', 'author_id', 'author'],
            ],
        ]);
});

test('can view single book with author', function () {
    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create([
        'title' => 'Book Title',
        'author_id' => $author->id,
    ]);

    $response = $this->getJson("/api/books/{$book->id}");

    $response->assertStatus(200)
        ->assertJson([
            'data' => [
                'id' => $book->id,
                'title' => 'Book Title',
                'author_id' => $author->id,
                'author' => [
                    'name' => 'Author Name',
                ],
            ],
        ]);
});

test('returns 404 for non-existent book', function () {
    $response = $this->getJson('/api/books/999');

    $response->assertStatus(404);
});

test('authenticated user can create book', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);
    $author = Author::create(['name' => 'Author Name']);

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->postJson('/api/books', [
            'title' => 'New Book',
            'description' => 'Book Description',
            'author_id' => $author->id,
        ]);

    $response->assertStatus(201)
        ->assertJson([
            'data' => [
                'title' => 'New Book',
                'author_id' => $author->id,
            ],
        ]);

    $this->assertDatabaseHas('books', ['title' => 'New Book']);
});

test('unauthenticated user cannot create book', function () {
    $author = Author::create(['name' => 'Author Name']);

    $response = $this->postJson('/api/books', [
        'title' => 'New Book',
        'author_id' => $author->id,
    ]);

    $response->assertStatus(401);
});

test('cannot create book without title', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);
    $author = Author::create(['name' => 'Author Name']);

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->postJson('/api/books', [
            'author_id' => $author->id,
        ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['title']);
});

test('cannot create book with non-existent author', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->postJson('/api/books', [
            'title' => 'New Book',
            'author_id' => 999,
        ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['author_id']);
});

test('authenticated user can update book', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);
    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create(['title' => 'Old Title', 'author_id' => $author->id]);

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->putJson("/api/books/{$book->id}", [
            'title' => 'New Title',
        ]);

    $response->assertStatus(200)
        ->assertJson([
            'data' => [
                'title' => 'New Title',
            ],
        ]);

    $this->assertDatabaseHas('books', ['title' => 'New Title']);
});

test('unauthenticated user cannot update book', function () {
    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create(['title' => 'Old Title', 'author_id' => $author->id]);

    $response = $this->putJson("/api/books/{$book->id}", [
        'title' => 'New Title',
    ]);

    $response->assertStatus(401);
});

test('authenticated user can delete book', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);
    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create(['title' => 'To Be Deleted', 'author_id' => $author->id]);

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->deleteJson("/api/books/{$book->id}");

    $response->assertStatus(204);

    $this->assertDatabaseMissing('books', ['id' => $book->id]);
});

test('unauthenticated user cannot delete book', function () {
    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create(['title' => 'To Be Deleted', 'author_id' => $author->id]);

    $response = $this->deleteJson("/api/books/{$book->id}");

    $response->assertStatus(401);
});

test('book title is required', function () {
    $author = Author::create(['name' => 'Author Name']);
    expect(fn () => Book::create([
        'author_id' => $author->id,
    ]))->toThrow(\Illuminate\Database\QueryException::class);
});
