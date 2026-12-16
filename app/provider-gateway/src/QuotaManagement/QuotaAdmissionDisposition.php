<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

enum QuotaAdmissionDisposition: string
{
    case ADMITTED = 'admitted';
    case BLOCKED = 'blocked';
    case DEFERRED = 'deferred';
    case UNCERTAIN = 'uncertain';
}
