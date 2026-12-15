<?php

declare(strict_types=1);

namespace App\MarketData\Quality;

enum QualityOutcome: string
{
    case VALID = 'valid';
    case INVALID = 'invalid';
    case PENDING = 'pending';
}
