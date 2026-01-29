<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('Starting database seeding...');

        try {
            DB::transaction(function () {
                // Clean existing data to avoid duplicates
                $this->command->info('Cleaning existing data...');
                DB::statement('TRUNCATE TABLE books, authors RESTART IDENTITY CASCADE');

                // Create authors with books
                $this->command->info('Creating authors with books...');
                $authors = \App\Models\Author::factory(5)
                    ->has(\App\Models\Book::factory(3), 'books')
                    ->create();

                $this->command->info("Created {$authors->count()} authors with 3 books each");

                // Update books_count manually (events are disabled)
                $this->command->info('Updating books count...');
                $this->updateBooksCount();

                $this->command->info('Database seeding completed successfully!');
            });

        } catch (\Exception $e) {
            $this->command->error('Database seeding failed: '.$e->getMessage());
            Log::error('Seeder failure', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Update books_count for all authors.
     */
    private function updateBooksCount(): void
    {
        $bookCounts = \App\Models\Book::query()
            ->selectRaw('author_id, COUNT(*) as count')
            ->groupBy('author_id')
            ->pluck('count', 'author_id');

        foreach ($bookCounts as $authorId => $count) {
            \App\Models\Author::where('id', $authorId)->update(['books_count' => $count]);
        }
    }
}
