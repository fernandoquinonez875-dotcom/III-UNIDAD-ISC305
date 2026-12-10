<?php

namespace Tests\Feature;

use Tests\TestCase;

class SinAcceptTest extends TestCase
{
    public function test_api_sin_accept_json_tambien_responde_401_json(): void
    {
        $this->get('/api/categorias')->assertUnauthorized()->assertJson(['message' => 'Unauthenticated.']);
    }
}
