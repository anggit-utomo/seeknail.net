<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

enum IngestionDisposition: string
{
    case ACCEPT = 'accept';
    case DEFER = 'defer';
    case QUARANTINE = 'quarantine';
    case REJECT = 'reject';
    case RECONCILE = 'reconcile';
    case PARTIAL = 'partial';
}
