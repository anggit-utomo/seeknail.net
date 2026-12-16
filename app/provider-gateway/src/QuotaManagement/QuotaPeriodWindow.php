<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class QuotaPeriodWindow
{
    public function __construct(
        public DateTimeImmutable $startsAt,
        public DateTimeImmutable $endsAt,
        public string $limitState,
        public ?int $providerLimit,
        public int $internalLimit,
        public int $protectedReserve,
    ) {
        if ($startsAt->getOffset() !== 0
            || $endsAt->getOffset() !== 0
            || $endsAt <= $startsAt
            || !in_array($limitState, ['known', 'verified_uncapped', 'unknown'], true)
            || $internalLimit < 1
            || $protectedReserve < 0
            || $protectedReserve > $internalLimit
            || ($limitState === 'known'
                ? ($providerLimit === null || $providerLimit < 1 || $protectedReserve > $providerLimit)
                : $providerLimit !== null)
        ) {
            throw new InvalidArgumentException('Subscription period window configuration is invalid.');
        }
    }
}
