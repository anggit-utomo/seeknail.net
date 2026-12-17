<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

use App\ProviderGateway\Adapter\EquticksAdapter;
use App\ProviderGateway\Exception\ProviderErrorKind;
use App\ProviderGateway\Exception\ProviderException;
use App\ProviderGateway\Quota\QuotaHeaderParser;
use App\ProviderGateway\Quota\QuotaValueState;
use App\ProviderGateway\Response\CandlesResponse;
use App\ProviderGateway\Response\QuotesResponse;
use App\ProviderGateway\Response\SearchResponse;
use App\ProviderGateway\Response\SymbolResponse;
use InvalidArgumentException;
use Throwable;

/**
 * Application dispatch seam. The wrapped adapter is intrinsically mock-only.
 */
final readonly class QuotaControlledProvider
{
    public function __construct(
        private QuotaAdmissionService $admission,
        private EquticksAdapter $provider,
    ) {
    }

    public function search(
        QuotaAttemptIntent $intent,
        string $query,
        string $market,
    ): QuotaDispatchOutcome {
        return $this->dispatch('search', $intent, fn (): SearchResponse => $this->provider->search($query, $market));
    }

    public function symbol(
        QuotaAttemptIntent $intent,
        string $symbol,
    ): QuotaDispatchOutcome {
        return $this->dispatch('symbol', $intent, fn (): SymbolResponse => $this->provider->symbol($symbol));
    }

    public function candles(
        QuotaAttemptIntent $intent,
        string $symbol,
        ?string $timeframe = null,
        ?int $count = null,
        ?string $adjustment = null,
        ?string $session = null,
        ?callable $beforeProviderIo = null,
    ): QuotaDispatchOutcome {
        return $this->dispatch(
            'candles',
            $intent,
            fn (): CandlesResponse => $this->provider->candles(
                $symbol,
                $timeframe,
                $count,
                $adjustment,
                $session,
            ),
            $beforeProviderIo,
        );
    }

    /**
     * @param list<string> $symbols
     */
    public function quotes(
        QuotaAttemptIntent $intent,
        array $symbols,
    ): QuotaDispatchOutcome {
        return $this->dispatch('quotes', $intent, fn (): QuotesResponse => $this->provider->quotes($symbols));
    }

    /**
     * @param callable(): object $operation
     * @param null|callable(): bool $beforeProviderIo
     */
    private function dispatch(
        string $expectedOperation,
        QuotaAttemptIntent $intent,
        callable $operation,
        ?callable $beforeProviderIo = null,
    ): QuotaDispatchOutcome
    {
        if ($intent->operation !== $expectedOperation) {
            return new QuotaDispatchOutcome(
                QuotaDispatchDisposition::BLOCKED,
                $intent->attemptId,
                'ENDPOINT_WEIGHT_OPERATION_MISMATCH',
            );
        }

        $admission = $this->admission->admit($intent);
        if ($admission->disposition !== QuotaAdmissionDisposition::ADMITTED) {
            return new QuotaDispatchOutcome(
                self::dispatchDisposition($admission->disposition),
                $intent->attemptId,
                $admission->reasonCode,
                availableAt: $admission->retryAt,
            );
        }

        $authorization = $this->admission->authorizeDispatch($intent->attemptId);
        if ($authorization->disposition !== QuotaAdmissionDisposition::ADMITTED
            || $authorization->dispatchToken === null
        ) {
            return new QuotaDispatchOutcome(
                self::dispatchDisposition($authorization->disposition),
                $intent->attemptId,
                $authorization->reasonCode,
                availableAt: $authorization->retryAt,
            );
        }

        try {
            if ($beforeProviderIo !== null && !$beforeProviderIo()) {
                $released = $this->admission->releaseUndispatched(
                    $intent->attemptId,
                    'work_claim_fenced_before_provider_io',
                    $authorization->dispatchToken,
                );

                return new QuotaDispatchOutcome(
                    $released ? QuotaDispatchDisposition::BLOCKED : QuotaDispatchDisposition::UNCERTAIN,
                    $intent->attemptId,
                    $released
                        ? 'WORK_CLAIM_FENCED_BEFORE_PROVIDER_IO'
                        : 'WORK_CLAIM_FENCE_AND_QUOTA_RELEASE_UNCERTAIN',
                );
            }
            $response = $operation();
            $metadata = $response->metadata;
            $reconciled = $this->admission->reconcile(
                $intent->attemptId,
                $metadata->httpStatus,
                $metadata->quota,
                null,
                'provider_response',
            );
            if ($reconciled !== QuotaAdmissionDisposition::ADMITTED) {
                return new QuotaDispatchOutcome(
                    QuotaDispatchDisposition::UNCERTAIN,
                    $intent->attemptId,
                    'RESPONSE_ACCOUNTING_UNCERTAIN',
                );
            }

            return new QuotaDispatchOutcome(
                QuotaDispatchDisposition::DISPATCHED,
                $intent->attemptId,
                'RECONCILED',
                $response,
            );
        } catch (ProviderException $exception) {
            $this->admission->reconcile(
                $intent->attemptId,
                $exception->httpStatus,
                $exception->quota,
                $exception->kind,
                'provider_exception',
            );
            $retryAfter = $exception->quota->retryAfterSeconds;

            return new QuotaDispatchOutcome(
                $exception->kind === ProviderErrorKind::RATE_LIMITED
                    ? QuotaDispatchDisposition::DEFERRED
                    : QuotaDispatchDisposition::PROVIDER_FAILED,
                $intent->attemptId,
                $exception->kind === ProviderErrorKind::RATE_LIMITED
                    ? 'RATE_LIMITED_CHARGE_UNCERTAIN'
                    : 'PROVIDER_FAILURE_CHARGE_UNCERTAIN',
                null,
                $exception->kind,
                $retryAfter->state === QuotaValueState::VALID ? $retryAfter->value : null,
            );
        } catch (InvalidArgumentException) {
            // Authorization is already durable; absent an explicit adapter-level
            // proof of non-send, retain the conservative potential charge.
            $this->admission->reconcile(
                $intent->attemptId,
                null,
                QuotaHeaderParser::parse([]),
                ProviderErrorKind::INVALID_INPUT,
                'provider_exception',
            );

            return new QuotaDispatchOutcome(
                QuotaDispatchDisposition::UNCERTAIN,
                $intent->attemptId,
                'AUTHORIZED_ATTEMPT_NOT_PROVEN_UNDISPATCHED',
                null,
                ProviderErrorKind::INVALID_INPUT,
            );
        } catch (Throwable) {
            $this->admission->reconcile(
                $intent->attemptId,
                null,
                QuotaHeaderParser::parse([]),
                ProviderErrorKind::TRANSPORT_FAILURE,
                'provider_exception',
            );

            return new QuotaDispatchOutcome(
                QuotaDispatchDisposition::UNCERTAIN,
                $intent->attemptId,
                'DISPATCH_OR_CHARGE_UNCERTAIN',
                null,
                ProviderErrorKind::TRANSPORT_FAILURE,
            );
        }
    }

    private static function dispatchDisposition(QuotaAdmissionDisposition $disposition): QuotaDispatchDisposition
    {
        return match ($disposition) {
            QuotaAdmissionDisposition::ADMITTED => QuotaDispatchDisposition::DISPATCHED,
            QuotaAdmissionDisposition::BLOCKED => QuotaDispatchDisposition::BLOCKED,
            QuotaAdmissionDisposition::DEFERRED => QuotaDispatchDisposition::DEFERRED,
            QuotaAdmissionDisposition::UNCERTAIN => QuotaDispatchDisposition::UNCERTAIN,
        };
    }
}
