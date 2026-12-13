<?php

declare(strict_types=1);

use Marko\Testing\Http\TestClient;

it('serves a minimal liveness response without external data', function (): void {
    TestClient::boot(dirname(__DIR__))
        ->get('/health/live')
        ->assertOk()
        ->assertJson(['status' => 'ok']);
});
