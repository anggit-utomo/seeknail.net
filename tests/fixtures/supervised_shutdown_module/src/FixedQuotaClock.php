<?php

declare(strict_types=1);

namespace Tests\SupervisedShutdown;

use App\ProviderGateway\QuotaManagement\QuotaClock;
use DateTimeImmutable;

final readonly class FixedQuotaClock implements QuotaClock
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2037-03-22T12:00:00Z');
    }
}
