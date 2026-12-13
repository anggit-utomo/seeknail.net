<?php

declare(strict_types=1);

namespace App\ProviderGateway\Quota;

enum QuotaValueState: string
{
    case ABSENT = 'absent';
    case VALID = 'valid';
    case MALFORMED = 'malformed';
}
