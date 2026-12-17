<?php

declare(strict_types=1);

namespace Tests\SupervisedShutdown;

use App\MarketData\Ingestion\SyntheticCandleEvidence;
use App\Operations\BackgroundJobs\RegisteredSyntheticIngestionWorkCatalog;
use App\Operations\BackgroundJobs\SyntheticIngestionWorkDefinition;
use App\Operations\BackgroundJobs\SyntheticIngestionWorkCatalogInterface;
use App\ProviderGateway\Transport\TransportResponse;

final readonly class SupervisedShutdownCatalog implements SyntheticIngestionWorkCatalogInterface
{
    private RegisteredSyntheticIngestionWorkCatalog $catalog;

    public function __construct()
    {
        $dates = [];
        $sessionDates = [];
        $observedAt = [];
        $completion = [];
        $zeroSemantics = [];

        for ($day = 1; $day <= 21; $day++) {
            $date = sprintf('2037-03-%02d', $day);
            $time = (string) (1000 + $day);
            $dates[] = $date;
            $sessionDates[$time] = $date;
            $observedAt[$time] = $date . 'T08:00:00Z';
            $completion[$time] = 'completed';
            $zeroSemantics[$time] = true;
        }

        $body = '{"candles":[' . implode(',', array_map(
            static fn (int $index): string => sprintf(
                '{"time":%d,"open":10.00000000000000000001,"high":12.00000000000000000002,"low":9.00000000000000000001,"close":11.00000000000000000001,"volume":0}',
                1000 + $index,
            ),
            range(1, 21),
        )) . '],"meta":{"requested":21,"returned":21}}';

        $evidence = new SyntheticCandleEvidence(
            providerSymbol: 'IDX:TEST01',
            exchangeCode: 'IDX',
            timeframe: 'D',
            currency: 'IDR',
            volumeUnit: 'share',
            priceAdjustmentBasis: 'raw',
            volumeAdjustmentBasis: 'raw',
            adjustmentMethod: null,
            adjustmentVersion: null,
            sessionBasis: 'synthetic-local-session-v1',
            mappingVersion: 'synthetic-map-v1',
            normalizationVersion: 'm02.4-exact-decimal-v1',
            rightsPolicyId: 'a1000000-0000-4000-8000-000000000001',
            universeId: 'a6000000-0000-4000-8000-000000000001',
            calendarVersion: 'synthetic-calendar-v1',
            expectedSessionDates: $dates,
            sessionDateByProviderTime: $sessionDates,
            observedAtByProviderTime: $observedAt,
            completionStatusByProviderTime: $completion,
            zeroVolumeSemanticsVerifiedByProviderTime: $zeroSemantics,
            receivedAt: '2037-03-22T12:00:00Z',
            assessedAt: '2037-03-22T12:00:00Z',
            expectedAvailableAt: '2037-03-22T00:00:00Z',
            staleAfter: '2037-03-23T00:00:00Z',
        );

        $this->catalog = new RegisteredSyntheticIngestionWorkCatalog([
            'IDX:TEST01' => new SyntheticIngestionWorkDefinition(
                accountId: 'a1000000-0000-4000-8000-000000000099',
                providerSymbol: 'IDX:TEST01',
                count: 21,
                providerResponse: new TransportResponse(
                    200,
                    ['X-Quota-Remaining' => '48', 'X-Quota-Period-Remaining' => '198'],
                    $body,
                ),
                evidence: $evidence,
                runId: 'supervised-shutdown-run',
                actorRef: 'synthetic-supervisor-fixture',
                policyVersion: 'supervised-shutdown-v1',
            ),
        ]);
    }

    public function resolve(string $targetId, int $schemaVersion): ?SyntheticIngestionWorkDefinition
    {
        return $this->catalog->resolve($targetId, $schemaVersion);
    }
}
