<?php

namespace App\Providers;

use App\Events\BookCreated;
use App\Events\BookDeleted;
use App\Listeners\BookCreatedListener;
use App\Listeners\BookDeletedListener;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(BookCreated::class, BookCreatedListener::class);
        Event::listen(BookDeleted::class, BookDeletedListener::class);
    }
}
