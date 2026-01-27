<?php

namespace App\Listeners;

use App\Events\BookDeleted;
use App\Jobs\UpdateAuthorBooksCount;

class BookDeletedListener
{
    public function handle(BookDeleted $event): void
    {
        UpdateAuthorBooksCount::dispatch($event->author);
    }
}
