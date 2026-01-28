<?php

test('the swagger documentation is accessible', function () {
    $response = $this->get('/api/docs');

    $response->assertStatus(200);
});

test('the root route redirects to swagger documentation', function () {
    $response = $this->get('/api');

    $response->assertRedirect('/api/docs');
});

test('the swagger json is accessible', function () {
    $response = $this->get('/api/docs/json');

    $response->assertStatus(200);
});

test('the root app route redirects to swagger documentation', function () {
    $response = $this->get('/');

    $response->assertRedirect('/api/docs');
});
