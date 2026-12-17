<?php

declare(strict_types=1);

namespace App\MarketData\Ingestion;

use App\MarketData\Quality\QualityOutcome;
use App\ProviderGateway\Response\ResponseCompleteness;

final readonly class CandleIngestionResult
{
    /**
     * @param list<string> $reasonCodes
     * @param list<string> $missingSessionDates
     * @param list<string> $freshnessLimitations
     * @param list<array{
     *     session_date: string,
     *     disposition: string,
     *     revision_id: ?string,
     *     reason_codes: list<string>,
     *     affected_scope?: array<string, string>
     * }> $observations
     * @param list<array{session_date: string, instrument_id: string, series_id: string}> $corrections
     */
    public function __construct(
        public IngestionDisposition $disposition,
        public QualityOutcome $qualityOutcome,
        public ReadinessOutcome $readiness,
        public ResponseCompleteness $providerCompleteness,
        public ScopeCompleteness $scopeCompleteness,
        public FreshnessOutcome $freshness,
        public int $expectedCount,
        public int $receivedCount,
        public int $validCount,
        public int $persistedCount,
        public array $missingSessionDates,
        public array $reasonCodes,
        public array $observations,
        public ?string $lastValidSessionDate = null,
        public array $freshnessLimitations = [],
        public array $corrections = [],
    ) {
    }
}
