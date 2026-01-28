<?php

use App\Events\BookCreated;
use App\Events\BookDeleted;
use App\Jobs\UpdateAuthorBooksCount;
use App\Models\Author;
use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;

uses(RefreshDatabase::class);

test('job updates author books_count correctly', function () {
    $author = Author::create(['name' => 'Author Name']);
    Book::create(['title' => 'Book 1', 'author_id' => $author->id]);
    Book::create(['title' => 'Book 2', 'author_id' => $author->id]);

    // Manually run the job
    (new UpdateAuthorBooksCount($author))->handle();

    $author->refresh();
    expect((int) $author->books_count)->toBe(2);
});

test('job handles author with zero books', function () {
    $author = Author::create(['name' => 'Author Name']);

    (new UpdateAuthorBooksCount($author))->handle();

    $author->refresh();
    expect((int) $author->books_count)->toBe(0);
});

test('book created event is dispatched when book is created', function () {
    Event::fake();

    $author = Author::create(['name' => 'Author Name']);

    $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $token = auth('api')->attempt(['email' => 'test@example.com', 'password' => 'password123']);

    $this->withHeader('Authorization', "Bearer $token")
        ->postJson('/api/books', [
            'title' => 'New Book',
            'author_id' => $author->id,
        ]);

    Event::assertDispatched(BookCreated::class);
});

test('book deleted event is dispatched when book is deleted', function () {
    Event::fake();

    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create(['title' => 'To Delete', 'author_id' => $author->id]);

    $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $token = auth('api')->attempt(['email' => 'test@example.com', 'password' => 'password123']);

    $this->withHeader('Authorization', "Bearer $token")
        ->deleteJson("/api/books/{$book->id}");

    Event::assertDispatched(BookDeleted::class);
});

test('books_count is updated automatically when book is created', function () {
    $author = Author::create(['name' => 'Author Name']);

    $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $token = auth('api')->attempt(['email' => 'test@example.com', 'password' => 'password123']);

    $this->withHeader('Authorization', "Bearer $token")
        ->postJson('/api/books', [
            'title' => 'New Book',
            'author_id' => $author->id,
        ]);

    $author->refresh();
    expect((int) $author->books_count)->toBe(1);
});

test('books_count is updated automatically when book is deleted', function () {
    $author = Author::create(['name' => 'Author Name']);
    $book = Book::create(['title' => 'To Delete', 'author_id' => $author->id]);
    $author->update(['books_count' => 1]);

    $this->postJson('/api/register', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $token = auth('api')->attempt(['email' => 'test@example.com', 'password' => 'password123']);

    $this->withHeader('Authorization', "Bearer $token")
        ->deleteJson("/api/books/{$book->id}");

    $author->refresh();
    expect((int) $author->books_count)->toBe(0);
});
