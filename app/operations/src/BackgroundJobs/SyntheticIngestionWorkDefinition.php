<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use App\MarketData\Ingestion\SyntheticCandleEvidence;
use App\ProviderGateway\Transport\TransportResponse;
use InvalidArgumentException;

/**
 * Ephemeral, explicitly authorized fixture data. It is resolved at execution time
 * and is never copied into the durable queue payload.
 */
final readonly class SyntheticIngestionWorkDefinition
{
    public function __construct(
        public string $accountId,
        public string $providerSymbol,
        public int $count,
        public TransportResponse $providerResponse,
        public SyntheticCandleEvidence $evidence,
        public string $runId,
        public string $actorRef,
        public string $policyVersion,
    ) {
        if (
            $providerSymbol === ''
            || $count < 1
            || $count > 21
            || $runId === ''
            || $actorRef === ''
            || $policyVersion === ''
            || $evidence->providerSymbol !== $providerSymbol
        ) {
            throw new InvalidArgumentException('Synthetic ingestion work definition is invalid or unbounded.');
        }
    }
}
