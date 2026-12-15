<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

enum ReadinessOutcome: string
{
    case READY = 'ready';
    case UNAVAILABLE = 'unavailable';
    case PENDING = 'pending';
}
