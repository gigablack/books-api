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
    /**
     * @OA\Get(
     *     path="/books",
     *     summary="Listar todos los libros",
     *     tags={"Books"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Lista de libros paginada",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Book")),
     *             @OA\Property(property="links", type="object"),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     */
    public function index()
    {
        $books = Book::with('author')->paginate();

        return BookResource::collection($books);
    }

    /**
     * @OA\Post(
     *     path="/books",
     *     summary="Crear un nuevo libro",
     *     tags={"Books"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"title", "author_id"},
     *
     *             @OA\Property(property="title", type="string", example="Cien años de soledad"),
     *             @OA\Property(property="description", type="string", example="Obra maestra"),
     *             @OA\Property(property="author_id", type="integer", example=1)
     *         )
     *     ),
     *
     *     @OA\Response(response=201, description="Libro creado", @OA\JsonContent(ref="#/components/schemas/Book")),
     *     @OA\Response(response=422, description="Error de validación")
     * )
     */
    public function store(StoreBookRequest $request)
    {
        $book = Book::create($request->validated());

        event(new BookCreated($book->author));

        return new BookResource($book);
    }

    /**
     * @OA\Get(
     *     path="/books/{id}",
     *     summary="Obtener un libro específico",
     *     tags={"Books"},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Datos del libro", @OA\JsonContent(ref="#/components/schemas/Book")),
     *     @OA\Response(response=404, description="Libro no encontrado")
     * )
     */
    public function show(Book $book)
    {
        $book->load('author');

        return new BookResource($book);
    }

    /**
     * @OA\Put(
     *     path="/books/{id}",
     *     summary="Actualizar un libro",
     *     tags={"Books"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\RequestBody(
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="title", type="string", example="Nuevo Título"),
     *             @OA\Property(property="description", type="string", example="Nueva Descripción")
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="Libro actualizado", @OA\JsonContent(ref="#/components/schemas/Book")),
     *     @OA\Response(response=404, description="Libro no encontrado")
     * )
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return new BookResource($book);
    }

    /**
     * @OA\Delete(
     *     path="/books/{id}",
     *     summary="Eliminar un libro",
     *     tags={"Books"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=204, description="Libro eliminado exitosamente"),
     *     @OA\Response(response=404, description="Libro no encontrado")
     * )
     */
    public function destroy(Book $book)
    {
        $author = $book->author;
        $book->delete();

        event(new BookDeleted($author));

        return response()->noContent();
    }
}
