<?php

declare(strict_types=1);

namespace App\Health\Controller;

use Marko\Database\Connection\ConnectionInterface;
use Marko\Routing\Attributes\Get;
use Marko\Routing\Http\Response;
use Throwable;

final readonly class HealthController
{
    public function __construct(
        private ConnectionInterface $connection,
    ) {}

    #[Get('/health/live')]
    public function live(): Response
    {
        return Response::json(['status' => 'ok']);
    }

    #[Get('/health/ready')]
    public function ready(): Response
    {
        try {
            $this->connection->query('SELECT 1');
        } catch (Throwable) {
            return Response::json(['status' => 'unavailable'], 503);
        }

        return Response::json(['status' => 'ready']);
    }
}
