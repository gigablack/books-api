<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @OA\Schema(
 *     title="Book",
 *     description="Modelo de Libro",
 *
 *     @OA\Property(property="id", type="integer", example=1),
 *     @OA\Property(property="title", type="string", example="Cien años de soledad"),
 *     @OA\Property(property="description", type="string", example="Obra maestra de la literatura"),
 *     @OA\Property(property="author_id", type="integer", example=1)
 * )
 */
class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'author_id',
    ];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
}
