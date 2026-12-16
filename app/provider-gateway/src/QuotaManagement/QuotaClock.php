<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use DateTimeImmutable;

interface QuotaClock
{
    public function now(): DateTimeImmutable;
}
