<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use App\MarketData\Ingestion\CandleIngestionService;
use App\MarketData\Ingestion\DurableIngestionState;
use App\MarketData\Ingestion\IngestionDisposition;
use App\ProviderGateway\Adapter\EquticksAdapter;
use App\ProviderGateway\Exception\ProviderErrorKind;
use App\ProviderGateway\Json\LosslessJsonCodec;
use App\ProviderGateway\QuotaManagement\QuotaAdmissionService;
use App\ProviderGateway\QuotaManagement\QuotaAttemptIntent;
use App\ProviderGateway\QuotaManagement\QuotaControlledProvider;
use App\ProviderGateway\QuotaManagement\QuotaDispatchDisposition;
use App\ProviderGateway\Transport\MockTransport;
use DateTimeImmutable;
use Marko\Database\Connection\TransactionInterface;
use Psr\Clock\ClockInterface;
use RuntimeException;
use Throwable;

final readonly class SyntheticCandleIngestionWorkHandler implements WorkIntentHandlerInterface
{
    public const string JOB_TYPE = 'synthetic.candle_ingestion';

    public function __construct(
        private WorkIntentService $work,
        private QuotaAdmissionService $quota,
        private CandleIngestionService $ingestion,
        private DurableIngestionState $ingestionState,
        private SyntheticIngestionWorkCatalogInterface $catalog,
        private ClockInterface $clock,
        private TransactionInterface $transaction,
        private SyntheticRetryPolicy $retryPolicy = new SyntheticRetryPolicy(
            maximumExternalAttempts: 3,
            initialDelaySeconds: 5,
            multiplier: 2,
            maximumDelaySeconds: 60,
            providerTimeoutSeconds: 15,
            logicalDeadlineSeconds: 300,
        ),
    ) {
    }

    public function handle(WorkClaim $claim, array $intent): WorkExecutionResult
    {
        if (
            ($intent['job_type'] ?? null) !== self::JOB_TYPE
            || (int) ($intent['schema_version'] ?? 0) !== 1
            || ($intent['work_id'] ?? null) !== $claim->workId
            || (int) ($intent['generation'] ?? 0) !== $claim->workGeneration
            || !($intent['deadline_at'] ?? null) instanceof DateTimeImmutable
        ) {
            return WorkExecutionResult::failed('UNSUPPORTED_OR_INCOMPATIBLE_WORK');
        }

        $definition = $this->catalog->resolve((string) $intent['target_id'], 1);
        if ($definition === null) {
            return WorkExecutionResult::failed('SYNTHETIC_TARGET_NOT_AUTHORIZED');
        }
        if ($definition->providerSymbol !== $intent['target_id']) {
            return WorkExecutionResult::failed('SYNTHETIC_TARGET_IDENTITY_MISMATCH');
        }
        if (!$this->ingestion->isSyntheticExecutionAuthorized($definition->evidence)) {
            return WorkExecutionResult::failed('SYNTHETIC_SCOPE_NOT_AUTHORIZED');
        }

        $now = $this->clock->now();
        $deadline = $intent['deadline_at'];
        if ($deadline <= $now) {
            return WorkExecutionResult::failed('LOGICAL_DEADLINE_EXPIRED');
        }

        $externalAttempt = $this->work->beginExternalAttempt($claim, $now);
        if ($externalAttempt === null) {
            $attemptState = $this->work->latestExternalAttemptState($claim->workId);
            if (in_array($attemptState, ['authorized', 'dispatched', 'ambiguous'], true)) {
                return WorkExecutionResult::reconcile('PRIOR_EXTERNAL_ATTEMPT_REQUIRES_RECONCILIATION');
            }
            if ((int) ($intent['external_attempts'] ?? 0) >= (int) ($intent['external_attempt_limit'] ?? 0)) {
                return WorkExecutionResult::failed('EXTERNAL_ATTEMPT_BUDGET_EXHAUSTED');
            }

            return WorkExecutionResult::failed('EXTERNAL_ATTEMPT_AUTHORITY_UNAVAILABLE');
        }

        $fingerprint = hash('sha256', implode("\x1f", [
            'candles',
            $definition->providerSymbol,
            'D',
            (string) $definition->count,
            (string) ($definition->evidence->priceAdjustmentBasis ?? ''),
            (string) ($definition->evidence->sessionBasis ?? ''),
        ]));
        $quotaIntent = new QuotaAttemptIntent(
            $definition->accountId,
            $externalAttempt->attemptId,
            'candles',
            $claim->workId,
            $fingerprint,
        );
        $provider = new QuotaControlledProvider(
            $this->quota,
            new EquticksAdapter(
                new MockTransport([$definition->providerResponse]),
                new LosslessJsonCodec(),
            ),
        );

        $workAttemptDispatched = false;
        try {
            $dispatch = $provider->candles(
                $quotaIntent,
                $definition->providerSymbol,
                'D',
                $definition->count,
                $definition->evidence->priceAdjustmentBasis,
                $definition->evidence->sessionBasis,
                function () use (
                    $claim,
                    $definition,
                    $externalAttempt,
                    &$workAttemptDispatched,
                ): bool {
                    if (
                        !$this->work->renew($claim, $this->clock->now())
                        || !$this->ingestion->isSyntheticExecutionAuthorized($definition->evidence)
                    ) {
                        return false;
                    }
                    $workAttemptDispatched = $this->work->markExternalAttemptDispatched(
                        $claim,
                        $externalAttempt,
                        $this->clock->now(),
                    );

                    return $workAttemptDispatched;
                },
            );
        } catch (Throwable) {
            $this->work->finishExternalAttempt(
                $claim,
                $externalAttempt,
                'ambiguous',
                'PROVIDER_DISPATCH_OUTCOME_UNKNOWN',
                $this->clock->now(),
            );

            return WorkExecutionResult::reconcile('PROVIDER_DISPATCH_OUTCOME_UNKNOWN');
        }

        if ($dispatch->disposition === QuotaDispatchDisposition::UNCERTAIN) {
            $this->work->finishExternalAttempt(
                $claim,
                $externalAttempt,
                'ambiguous',
                $dispatch->reasonCode,
                $this->clock->now(),
            );

            return WorkExecutionResult::reconcile('QUOTA_OR_DISPATCH_OUTCOME_UNCERTAIN');
        }

        if ($dispatch->disposition === QuotaDispatchDisposition::BLOCKED) {
            $this->work->releaseExternalAttempt(
                $claim,
                $externalAttempt,
                $this->clock->now(),
                $dispatch->reasonCode,
                null,
            );

            return WorkExecutionResult::failed($dispatch->reasonCode);
        }

        if ($dispatch->disposition === QuotaDispatchDisposition::DEFERRED) {
            if ($workAttemptDispatched) {
                $this->work->finishExternalAttempt(
                    $claim,
                    $externalAttempt,
                    'failed',
                    $dispatch->reasonCode,
                    $this->clock->now(),
                );
            } else {
                $this->work->releaseExternalAttempt(
                    $claim,
                    $externalAttempt,
                    $this->clock->now(),
                    $dispatch->reasonCode,
                    $dispatch->availableAt,
                );
            }

            return $this->defer(
                $workAttemptDispatched ? RetryFailure::RATE_LIMITED : RetryFailure::QUOTA_DEFERRED,
                $workAttemptDispatched
                    ? $externalAttempt->attemptNumber
                    : max(0, $externalAttempt->attemptNumber - 1),
                (int) ($intent['deferrals'] ?? 0),
                $now,
                $deadline,
                $dispatch->retryAfterSeconds,
                $dispatch->availableAt,
            );
        }

        if ($dispatch->disposition === QuotaDispatchDisposition::PROVIDER_FAILED) {
            $error = $dispatch->providerError;
            $ambiguous = in_array($error, [
                ProviderErrorKind::TIMEOUT,
                ProviderErrorKind::TRANSPORT_FAILURE,
            ], true);
            $this->work->finishExternalAttempt(
                $claim,
                $externalAttempt,
                $ambiguous ? 'ambiguous' : 'failed',
                $dispatch->reasonCode,
                $this->clock->now(),
            );

            if ($ambiguous) {
                return WorkExecutionResult::reconcile('PROVIDER_OUTCOME_AMBIGUOUS');
            }

            if (in_array($error, [
                ProviderErrorKind::MALFORMED_JSON,
                ProviderErrorKind::CONTRACT_VIOLATION,
            ], true)) {
                $failure = new \App\ProviderGateway\Exception\ProviderException(
                    $error,
                    null,
                    \App\ProviderGateway\Quota\QuotaHeaderParser::parse([]),
                );
                $result = $this->ingestion->assessProviderFailure($failure);
                $observations = array_map(
                    static fn (string $date): array => [
                        'session_date' => $date,
                        'disposition' => 'quarantine',
                        'revision_id' => null,
                        'reason_codes' => $result->reasonCodes,
                    ],
                    $definition->evidence->expectedSessionDates,
                );
                $this->recordIngestionState($claim, $definition, $observations, []);

                return WorkExecutionResult::completed('PROVIDER_RESPONSE_QUARANTINED');
            }

            $failure = match ($error) {
                ProviderErrorKind::SERVER_ERROR,
                ProviderErrorKind::UNEXPECTED_STATUS => RetryFailure::TRANSIENT,
                ProviderErrorKind::RATE_LIMITED => RetryFailure::RATE_LIMITED,
                default => RetryFailure::PERMANENT,
            };

            return $this->defer(
                $failure,
                $externalAttempt->attemptNumber,
                (int) ($intent['deferrals'] ?? 0),
                $now,
                $deadline,
                $dispatch->retryAfterSeconds,
            );
        }

        if (!$this->work->renew($claim, $this->clock->now())) {
            return WorkExecutionResult::reconcile('CLAIM_LOST_AFTER_PROVIDER_RESPONSE');
        }

        try {
            return $this->transaction->transaction(function () use (
                $claim,
                $definition,
                $dispatch,
                $now,
                $deadline,
                $externalAttempt,
                $intent,
            ): WorkExecutionResult {
                if (!$this->work->lockCurrentClaim($claim, $this->clock->now())) {
                    throw new RuntimeException('The work claim is stale before canonical ingestion.');
                }

                $result = $this->ingestion->ingest(
                    $dispatch->response,
                    $definition->evidence,
                    $claim->workGeneration,
                );
                $this->recordIngestionState(
                    $claim,
                    $definition,
                    $result->observations,
                    $result->missingSessionDates,
                    $result->corrections,
                );
                if (!$this->work->finishExternalAttempt(
                    $claim,
                    $externalAttempt,
                    'settled',
                    'QUOTA_AND_PROVIDER_RESPONSE_RECONCILED',
                    $this->clock->now(),
                )) {
                    throw new RuntimeException('The provider response could not be durably linked to ingestion.');
                }
                $execution = match ($result->disposition) {
                    IngestionDisposition::ACCEPT => WorkExecutionResult::completed(
                        $result->corrections === []
                            ? 'INGESTION_ACCEPTED'
                            : 'INGESTION_ACCEPTED_CORRECTION_IMPACT_PENDING',
                    ),
                    IngestionDisposition::QUARANTINE => WorkExecutionResult::completed('INGESTION_QUARANTINED'),
                    IngestionDisposition::PARTIAL,
                    IngestionDisposition::DEFER => $this->defer(
                        RetryFailure::TRANSIENT,
                        $externalAttempt->attemptNumber,
                        (int) ($intent['deferrals'] ?? 0),
                        $now,
                        $deadline,
                    ),
                    IngestionDisposition::REJECT => WorkExecutionResult::failed('INGESTION_REJECTED'),
                    IngestionDisposition::RECONCILE => WorkExecutionResult::reconcile(
                        'INGESTION_REQUIRES_RECONCILIATION',
                    ),
                };
                $saved = match ($execution->state) {
                    'completed' => $this->work->complete($claim, $execution->reasonCode),
                    'failed' => $this->work->fail($claim, $execution->reasonCode),
                    'retry_wait' => $execution->availableAt !== null
                        && $this->work->defer($claim, $execution->availableAt, $execution->reasonCode),
                    'reconcile' => $this->work->requireReconciliation($claim, $execution->reasonCode),
                    default => false,
                };
                if (!$saved) {
                    throw new RuntimeException('The durable work outcome could not be committed with ingestion.');
                }

                return $execution;
            });
        } catch (Throwable) {
            // Provider I/O and quota are settled, but canonical/checkpoint outcome
            // may be partial or commit-ambiguous. The work outcome shares this
            // transaction; do not fetch again automatically.
            return WorkExecutionResult::reconcile('INGESTION_COMMIT_REQUIRES_RECONCILIATION');
        }
    }

    /**
     * @param list<array<string, mixed>> $observations
     * @param list<string> $missingSessionDates
     * @param list<array{session_date: string, instrument_id: string, series_id: string}> $corrections
     */
    private function recordIngestionState(
        WorkClaim $claim,
        SyntheticIngestionWorkDefinition $definition,
        array $observations,
        array $missingSessionDates,
        array $corrections = [],
    ): void {
        $this->ingestionState->record(
            checkpointKey: 'synthetic:' . $definition->providerSymbol . ':D',
            workId: $claim->workId,
            observations: $observations,
            providerCode: 'SYNTHETIC_FIXTURE',
            endpoint: 'candles',
            runId: $definition->runId,
            mappingVersion: $definition->evidence->mappingVersion,
            policyVersion: $definition->policyVersion,
            actorRef: $definition->actorRef,
            discoveredAt: $this->clock->now(),
            missingSessionDates: $missingSessionDates,
            corrections: $corrections,
        );
    }

    private function defer(
        RetryFailure $failure,
        int $externalAttempts,
        int $priorDeferrals,
        DateTimeImmutable $now,
        DateTimeImmutable $deadline,
        ?int $retryAfterSeconds = null,
        ?DateTimeImmutable $quotaAvailableAt = null,
    ): WorkExecutionResult {
        $decision = $this->retryPolicy->decide(
            $failure,
            $externalAttempts,
            $priorDeferrals,
            $now,
            $deadline,
            $retryAfterSeconds,
        );
        if ($decision->disposition === RetryDisposition::DEFER && $decision->availableAt !== null) {
            $availableAt = $quotaAvailableAt !== null && $quotaAvailableAt > $decision->availableAt
                ? $quotaAvailableAt
                : $decision->availableAt;
            if ($availableAt >= $deadline) {
                return WorkExecutionResult::failed('RETRY_WOULD_EXCEED_LOGICAL_DEADLINE');
            }

            return WorkExecutionResult::deferred($availableAt, $decision->reasonCode);
        }

        return match ($decision->disposition) {
            RetryDisposition::RECONCILE => WorkExecutionResult::reconcile($decision->reasonCode),
            RetryDisposition::BLOCKED => WorkExecutionResult::failed($decision->reasonCode),
            default => WorkExecutionResult::failed($decision->reasonCode),
        };
    }
}
