<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use DateTimeImmutable;
use InvalidArgumentException;

final readonly class QuotaConfiguration
{
    /**
     * @param array<string, int|null> $endpointWeights Null means unknown charging weight.
     * @param list<QuotaPeriodWindow> $additionalPeriodWindows Explicit following subscription windows for boundary exposure.
     */
    public function __construct(
        public string $accountId,
        public string $providerCode,
        public string $accountScopeId,
        public string $configurationId,
        public string $version,
        public DateTimeImmutable $effectiveAt,
        public string $dailyLimitState,
        public ?int $dailyLimit,
        public int $dailyInternalLimit,
        public int $dailyReserve,
        public string $periodLimitState,
        public ?int $periodLimit,
        public int $periodInternalLimit,
        public int $periodReserve,
        public DateTimeImmutable $periodStartsAt,
        public DateTimeImmutable $periodEndsAt,
        public string $rateLimitState,
        public int $rateLimit,
        public int $rateWindowSeconds,
        public string $ratePolicy,
        public array $endpointWeights,
        public string $status = 'active',
        public int $maximumDispatchDurationSeconds = 0,
        public array $additionalPeriodWindows = [],
    ) {
        foreach ([$accountId, $configurationId] as $id) {
            if (preg_match('/\A[0-9a-f]{8}-[0-9a-f]{4}-[1-8][0-9a-f]{3}-[89ab][0-9a-f]{3}-[0-9a-f]{12}\z/i', $id) !== 1) {
                throw new InvalidArgumentException('Quota identities must be UUIDs.');
            }
        }
        if ($providerCode === '' || $accountScopeId === '' || $version === '') {
            throw new InvalidArgumentException('Provider, shared account scope, and configuration version are required.');
        }
        if ($effectiveAt->getOffset() !== 0
            || $periodStartsAt->getOffset() !== 0
            || $periodEndsAt->getOffset() !== 0
            || $periodEndsAt <= $periodStartsAt
        ) {
            throw new InvalidArgumentException('Quota configuration windows must be explicit UTC instants.');
        }
        if (!in_array($status, ['active', 'unknown', 'disabled'], true)
            || !in_array($dailyLimitState, ['known', 'verified_uncapped', 'unknown'], true)
            || !in_array($periodLimitState, ['known', 'verified_uncapped', 'unknown'], true)
            || !in_array($rateLimitState, ['known', 'unknown'], true)
            || $ratePolicy !== 'sliding'
        ) {
            throw new InvalidArgumentException('Quota configuration contains an unsupported state or rate policy.');
        }
        self::assertLimit($dailyLimitState, $dailyLimit, $dailyInternalLimit, $dailyReserve, 'daily');
        self::assertLimit($periodLimitState, $periodLimit, $periodInternalLimit, $periodReserve, 'period');
        if ($rateLimit < 1 || $rateWindowSeconds < 1) {
            throw new InvalidArgumentException('Configured sliding rate limits must be positive.');
        }
        if ($maximumDispatchDurationSeconds < 0) {
            throw new InvalidArgumentException('Maximum dispatch duration cannot be negative.');
        }
        $periodWindows = [
            new QuotaPeriodWindow(
                $periodStartsAt,
                $periodEndsAt,
                $periodLimitState,
                $periodLimit,
                $periodInternalLimit,
                $periodReserve,
            ),
            ...$additionalPeriodWindows,
        ];
        $previousEnd = null;
        foreach ($periodWindows as $periodWindow) {
            if (!$periodWindow instanceof QuotaPeriodWindow
                || ($previousEnd !== null && $periodWindow->startsAt < $previousEnd)
            ) {
                throw new InvalidArgumentException('Additional period windows must be explicit and non-overlapping.');
            }
            $previousEnd = $periodWindow->endsAt;
        }
        foreach ($endpointWeights as $operation => $weight) {
            if (!is_string($operation) || $operation === ''
                || ($weight !== null && ($weight < 1 || $weight > PHP_INT_MAX))
            ) {
                throw new InvalidArgumentException('Endpoint weights must be positive integers or explicitly unknown.');
            }
        }
    }

    private static function assertLimit(
        string $state,
        ?int $providerLimit,
        int $internalLimit,
        int $reserve,
        string $window,
    ): void {
        if ($internalLimit < 1 || $reserve < 0 || $reserve > $internalLimit) {
            throw new InvalidArgumentException("The $window internal limit and reserve are invalid.");
        }
        if (($state === 'known' && ($providerLimit === null || $providerLimit < 1 || $reserve > $providerLimit))
            || ($state !== 'known' && $providerLimit !== null)
        ) {
            throw new InvalidArgumentException("The $window provider limit does not match its explicit state.");
        }
    }
}
