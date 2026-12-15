<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

enum FreshnessOutcome: string
{
    case FRESH = 'fresh';
    case DELAYED = 'delayed';
    case STALE = 'stale';
    case UNKNOWN = 'unknown';
}
