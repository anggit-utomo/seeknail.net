<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

enum QuotaDispatchDisposition: string
{
    case DISPATCHED = 'dispatched';
    case BLOCKED = 'blocked';
    case DEFERRED = 'deferred';
    case PROVIDER_FAILED = 'provider_failed';
    case UNCERTAIN = 'uncertain';
}
