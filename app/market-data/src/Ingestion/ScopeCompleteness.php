<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

enum ScopeCompleteness: string
{
    case COMPLETE = 'complete';
    case PARTIAL = 'partial';
    case UNAVAILABLE = 'unavailable';
}
