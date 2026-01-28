<?php

namespace App\Http\Controllers;

use App\Http\Requests\Author\StoreAuthorRequest;
use App\Http\Requests\Author\UpdateAuthorRequest;
use App\Http\Resources\AuthorResource;
use App\Models\Author;

class AuthorController extends Controller
{
    /**
     * @OA\Get(
     *     path="/authors",
     *     summary="Listar todos los autores",
     *     tags={"Authors"},
     *
     *     @OA\Response(
     *         response=200,
     *         description="Lista de autores paginada",
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/Author")),
     *             @OA\Property(property="links", type="object"),
     *             @OA\Property(property="meta", type="object")
     *         )
     *     )
     * )
     */
    public function index()
    {
        $authors = Author::paginate();

        return AuthorResource::collection($authors);
    }

    /**
     * @OA\Post(
     *     path="/authors",
     *     summary="Crear un nuevo autor",
     *     tags={"Authors"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\RequestBody(
     *         required=true,
     *
     *         @OA\JsonContent(
     *             required={"name"},
     *
     *             @OA\Property(property="name", type="string", example="Gabriel García Márquez"),
     *             @OA\Property(property="bio", type="string", example="Escritor colombiano"),
     *             @OA\Property(property="birth_date", type="string", format="date", example="1927-03-06")
     *         )
     *     ),
     *
     *     @OA\Response(response=201, description="Autor creado", @OA\JsonContent(ref="#/components/schemas/Author")),
     *     @OA\Response(response=422, description="Error de validación")
     * )
     */
    public function store(StoreAuthorRequest $request)
    {
        $author = Author::create($request->validated());

        return new AuthorResource($author);
    }

    /**
     * @OA\Get(
     *     path="/authors/{id}",
     *     summary="Obtener un autor específico",
     *     tags={"Authors"},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=200, description="Datos del autor", @OA\JsonContent(ref="#/components/schemas/Author")),
     *     @OA\Response(response=404, description="Autor no encontrado")
     * )
     */
    public function show(Author $author)
    {
        return new AuthorResource($author);
    }

    /**
     * @OA\Put(
     *     path="/authors/{id}",
     *     summary="Actualizar un autor",
     *     tags={"Authors"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\RequestBody(
     *
     *         @OA\JsonContent(
     *
     *             @OA\Property(property="name", type="string", example="Nuevo Nombre"),
     *             @OA\Property(property="bio", type="string", example="Nueva Bio")
     *         )
     *     ),
     *
     *     @OA\Response(response=200, description="Autor actualizado", @OA\JsonContent(ref="#/components/schemas/Author")),
     *     @OA\Response(response=404, description="Autor no encontrado")
     * )
     */
    public function update(UpdateAuthorRequest $request, Author $author)
    {
        $author->update($request->validated());

        return new AuthorResource($author);
    }

    /**
     * @OA\Delete(
     *     path="/authors/{id}",
     *     summary="Eliminar un autor",
     *     tags={"Authors"},
     *     security={{"bearerAuth":{}}},
     *
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *
     *     @OA\Response(response=204, description="Autor eliminado exitosamente"),
     *     @OA\Response(response=404, description="Autor no encontrado")
     * )
     */
    public function destroy(Author $author)
    {
        $author->delete();

        return response()->noContent();
    }
}
