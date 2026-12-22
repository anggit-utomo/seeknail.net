<?php

declare(strict_types=1);

namespace App\ConditionEngine\Contract;

enum ComparisonOperator: string
{
    case EQUAL = '=';
    case GREATER_THAN = '>';
    case LESS_THAN = '<';
}
