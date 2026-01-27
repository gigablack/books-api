<?php

namespace App\Http\Controllers;

use App\Events\BookCreated;
use App\Events\BookDeleted;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('author')->paginate();

        return BookResource::collection($books);
    }

    public function store(StoreBookRequest $request)
    {
        $book = Book::create($request->validated());

        event(new BookCreated($book->author));

        return new BookResource($book);
    }

    public function show(Book $book)
    {
        $book->load('author');

        return new BookResource($book);
    }

    public function update(UpdateBookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return new BookResource($book);
    }

    public function destroy(Book $book)
    {
        $author = $book->author;
        $book->delete();

        event(new BookDeleted($author));

        return response()->noContent();
    }
}
