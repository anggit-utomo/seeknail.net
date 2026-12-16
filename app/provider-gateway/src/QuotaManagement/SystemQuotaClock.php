<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use DateTimeImmutable;
use DateTimeZone;

final class SystemQuotaClock implements QuotaClock
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('now', new DateTimeZone('UTC'));
    }
}
