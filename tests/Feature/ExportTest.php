<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Maatwebsite\Excel\Facades\Excel;

uses(RefreshDatabase::class);

test('authenticated user can download export', function () {
    $user = User::factory()->create();
    $token = auth('api')->login($user);

    Excel::fake();

    $response = $this->withHeader('Authorization', "Bearer $token")
        ->getJson('/api/export');

    $response->assertStatus(200);
    Excel::assertDownloaded('books_api_export.xlsx');
});

test('unauthenticated user cannot download export', function () {
    $response = $this->getJson('/api/export');

    $response->assertStatus(401);
});
