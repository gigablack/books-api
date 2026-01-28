<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear 5 autores con 3 libros cada uno
        \App\Models\Author::factory(5)
            ->has(\App\Models\Book::factory(3), 'books')
            ->create();
    }
}
