<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

// La página de inicio lee los servicios de la base de datos, por eso la prueba necesita las tablas.
uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});
