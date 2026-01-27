<?php

use App\Models\Author;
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

test('author name is required', function () {
    expect(fn () => Author::create([
        'bio' => 'Some bio',
    ]))->toThrow(\Illuminate\Database\QueryException::class);
});
