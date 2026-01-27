<?php

namespace App\Listeners;

use App\Events\BookCreated;
use App\Jobs\UpdateAuthorBooksCount;

class BookCreatedListener
{
    public function handle(BookCreated $event): void
    {
        UpdateAuthorBooksCount::dispatch($event->author);
    }
}
