<?php

declare(strict_types=1);

namespace App\ConditionEngine\Contract;

enum MathematicalOutcome: string
{
    case MATCHED = 'matched';
    case NOT_MATCHED = 'not_matched';
    case UNAVAILABLE = 'unavailable';
}
