<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('swagger');
})->name('swagger.docs');

Route::get('/api/docs/json', function () {
    return response()->file(public_path('swagger.json'), [
        'Content-Type' => 'application/json',
    ]);
})->name('swagger.json');

Route::get('/api', function () {
    return redirect()->route('swagger.docs');
});

Route::get('/api/docs', function () {
    return redirect()->route('swagger.docs');
});
