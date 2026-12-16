<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use DateTimeImmutable;
use DateTimeZone;
use InvalidArgumentException;

final class FrozenQuotaClock implements QuotaClock
{
    private DateTimeImmutable $instant;

    public function __construct(DateTimeImmutable $instant)
    {
        $this->set($instant);
    }

    public function now(): DateTimeImmutable
    {
        return $this->instant;
    }

    public function set(DateTimeImmutable $instant): void
    {
        if ($instant->getOffset() !== 0) {
            throw new InvalidArgumentException('Quota clock instants must be UTC.');
        }

        $this->instant = $instant->setTimezone(new DateTimeZone('UTC'));
    }

    public function advanceSeconds(int $seconds): void
    {
        if ($seconds < 0) {
            throw new InvalidArgumentException('Quota clock cannot move backwards.');
        }

        $this->instant = $this->instant->modify('+' . $seconds . ' seconds');
    }
}
