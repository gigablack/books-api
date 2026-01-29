<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     title="Author",
 *     description="Modelo de Autor",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="name", type="string", example="Gabriel García Márquez"),
 *     @OA\Property(property="bio", type="string", example="Escritor colombiano"),
 *     @OA\Property(property="birth_date", type="string", format="date", example="1927-03-06"),
 *     @OA\Property(property="books_count", type="integer", example=10)
 * )
 */
class Author extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'bio',
        'birth_date',
        'books_count',
    ];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
