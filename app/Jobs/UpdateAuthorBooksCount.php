<?php

namespace App\Jobs;

use App\Models\Author;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class UpdateAuthorBooksCount implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Author $author)
    {
        //
    }

    public function handle(): void
    {
        $this->author->update([
            'books_count' => $this->author->books()->count(),
        ]);
    }
}
