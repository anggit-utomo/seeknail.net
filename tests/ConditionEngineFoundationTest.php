<?php

declare(strict_types=1);

use App\ConditionEngine\Contract\ComparisonEvidence;
use App\ConditionEngine\Contract\ComparisonOperator;
use App\ConditionEngine\Contract\EvaluationContext;
use App\ConditionEngine\Contract\EvaluationOutcome;
use App\ConditionEngine\Contract\MathematicalOutcome;
use App\ConditionEngine\Contract\ObservationRevisionReference;
use App\ConditionEngine\Contract\UnavailableReasonCode;
use App\ConditionEngine\Value\ExactDecimal;
use App\ConditionEngine\Value\ExactRational;
use Marko\Core\Module\ManifestParser;
use Marko\Core\Module\ModuleDiscovery;
use Marko\Testing\TestCase as MarkoTestCase;

uses(MarkoTestCase::class);

describe('M03.1 exact decimal values', function (): void {
    it('preserves the input lexeme and canonicalizes finite decimal values exactly', function (): void {
        $value = ExactDecimal::fromString('00012.3400e-1');
        $small = ExactDecimal::fromString('.0012');
        $negativeZero = ExactDecimal::fromString('-0.000e+1000');

        expect($value->sourceLexeme)->toBe('00012.3400e-1')
            ->and($value->value)->toBe('1.234')
            ->and($small->value)->toBe('0.0012')
            ->and($negativeZero->value)->toBe('0')
            ->and($negativeZero->sourceLexeme)->toBe('-0.000e+1000');
    });

    it('rejects malformed, non-finite, and unsupported precision inputs', function (): void {
        expect(fn () => ExactDecimal::fromString('NaN'))->toThrow(InvalidArgumentException::class)
            ->and(fn () => ExactDecimal::fromString('1.2.3'))->toThrow(InvalidArgumentException::class)
            ->and(fn () => ExactDecimal::fromString('1e99999999'))->toThrow(InvalidArgumentException::class)
            ->and(fn () => ExactDecimal::fromString('0.' . str_repeat('0', 16383) . '1'))
                ->toThrow(InvalidArgumentException::class);
    });

    it('adds and sums exact values with signs and different scales', function (): void {
        $sum = ExactDecimal::sum([
            ExactDecimal::fromString('999999999999999999999999999999.99'),
            ExactDecimal::fromString('0.01'),
            ExactDecimal::fromString('-1000000000000000000000000000000'),
        ]);

        expect($sum->value)->toBe('0')
            ->and(ExactDecimal::fromString('-1.2')->add(ExactDecimal::fromString('0.03'))->value)
                ->toBe('-1.17');
    });

    it('multiplies by integer operands without floating-point conversion', function (): void {
        $value = ExactDecimal::fromString('200.000001')->multiplyByInteger(20);

        expect($value->value)->toBe('4000.00002')
            ->and(ExactDecimal::fromString('-0.125')->multiplyByInteger(-8)->value)
                ->toBe('1')
            ->and(ExactDecimal::fromString('999999999999999999999999999999')->multiplyByInteger(20)->value)
                ->toBe('19999999999999999999999999999980');
    });

    it('compares exact decimals and computes correct extrema', function (): void {
        $values = array_map(ExactDecimal::fromString(...), ['1.2', '1.11', '-2', '0.001']);

        expect(ExactDecimal::fromString('1.2')->compareTo(ExactDecimal::fromString('1.11')))
            ->toBe(1)
            ->and(ExactDecimal::minimum($values)->value)->toBe('-2')
            ->and(ExactDecimal::maximum($values)->value)->toBe('1.2')
            ->and(ExactDecimal::fromString('0')->sign())->toBe(0)
            ->and(ExactDecimal::fromString('-0.001')->sign())->toBe(-1);
    });

    it('retains rational operands and normalizes denominator sign', function (): void {
        $ratio = ExactRational::fromDecimals(
            ExactDecimal::fromString('1'),
            ExactDecimal::fromString('3'),
        );
        $scaledRatio = ExactRational::fromDecimals(
            ExactDecimal::fromString('1.2'),
            ExactDecimal::fromString('0.3'),
        );
        $negative = new ExactRational('2', '-6');

        expect($ratio->numerator)->toBe('1')
            ->and($ratio->denominator)->toBe('3')
            ->and($scaledRatio->numerator)->toBe('120')
            ->and($scaledRatio->denominator)->toBe('30')
            ->and($negative->numerator)->toBe('-2')
            ->and($negative->denominator)->toBe('6')
            ->and(fn () => new ExactRational('1', '0'))->toThrow(InvalidArgumentException::class);
    });

    it('rounds derived values to 34 significant digits using half-even', function (): void {
        $evenTie = '1.' . str_repeat('0', 32) . '25';
        $oddTie = '1.' . str_repeat('0', 32) . '35';
        $carry = str_repeat('9', 34) . '5';

        expect(ExactDecimal::fromString($evenTie)->toDerivedRepresentation())
            ->toBe('1.' . str_repeat('0', 32) . '2')
            ->and(ExactDecimal::fromString($oddTie)->toDerivedRepresentation())
            ->toBe('1.' . str_repeat('0', 32) . '4')
            ->and(ExactDecimal::fromString($carry)->toDerivedRepresentation())
            ->toBe('1' . str_repeat('0', 35));
    });

    it('rounds literal non-midpoints, signed values, zero, and magnitude boundaries', function (): void {
        $evenRetained = '1.' . str_repeat('0', 32) . '2';
        $belowFive = ExactDecimal::fromString($evenRetained . '4');
        $aboveFive = ExactDecimal::fromString($evenRetained . '6');
        $fiveThenNonzero = ExactDecimal::fromString($evenRetained . '5001');
        $small = ExactDecimal::fromString('0.' . str_repeat('0', 9) . str_repeat('1', 33) . '24');
        $large = ExactDecimal::fromString('1' . str_repeat('0', 100) . '.' . str_repeat('0', 33) . '6');

        expect($belowFive->toDerivedRepresentation())->toBe($evenRetained)
            ->and($aboveFive->toDerivedRepresentation())->toBe('1.' . str_repeat('0', 32) . '3')
            ->and($fiveThenNonzero->toDerivedRepresentation())->toBe('1.' . str_repeat('0', 32) . '3')
            ->and(ExactDecimal::fromString('-' . $aboveFive->value)->toDerivedRepresentation())
                ->toBe('-1.' . str_repeat('0', 32) . '3')
            ->and(ExactDecimal::fromString('0')->toDerivedRepresentation())->toBe('0')
            ->and(ExactDecimal::fromString('-0.000e+1000')->toDerivedRepresentation())->toBe('0')
            ->and($small->toDerivedRepresentation())
                ->toBe('0.' . str_repeat('0', 9) . str_repeat('1', 33) . '2')
            ->and($large->toDerivedRepresentation())->toBe('1' . str_repeat('0', 100));
    });

    it('keeps 34-digit rounding out of exact predicates', function (): void {
        $boundary = ExactDecimal::fromString('2');
        $above = ExactDecimal::fromString('2.' . str_repeat('0', 33) . '1');

        expect($above->toDerivedRepresentation())->toBe('2')
            ->and($above->compareTo($boundary))->toBe(1);
    });

    it('accepts and rejects the existing decimal envelope and exponent boundaries', function (): void {
        $maxInteger = ExactDecimal::fromString('1' . str_repeat('0', 131071));
        $maxFraction = ExactDecimal::fromString('1e-16383');
        $expandedIntegerBoundary = ExactDecimal::fromString('1e131071');

        expect(strlen($maxInteger->value))->toBe(131072)
            ->and(strlen(explode('.', $maxFraction->value, 2)[1]))->toBe(16383)
            ->and(strlen($expandedIntegerBoundary->value))->toBe(131072)
            ->and(fn () => ExactDecimal::fromString('1e131072'))->toThrow(InvalidArgumentException::class)
            ->and(fn () => ExactDecimal::fromString('1e-16384'))->toThrow(InvalidArgumentException::class)
            ->and(fn () => ExactDecimal::fromString('1' . str_repeat('0', 131072)))
                ->toThrow(InvalidArgumentException::class);
    });
});

describe('M03.1 immutable evaluation contracts', function (): void {
    it('is discovered as a Marko module without framework bindings', function (): void {
        $discovery = new ModuleDiscovery(new ManifestParser());
        $modules = $discovery->discoverInApp(dirname(__DIR__) . '/app');
        $module = array_values(array_filter(
            $modules,
            static fn ($candidate): bool => $candidate->name === 'seeknail/condition-engine',
        ))[0] ?? null;

        expect($module)->not->toBeNull()
            ->and($module->autoload)->toBe(['App\\ConditionEngine\\' => 'src/'])
            ->and($module->bindings)->toBe([]);
    });

    it('retains ordered observation, rule, policy, provenance, and authority references', function (): void {
        $older = new ObservationRevisionReference(
            'candle-1',
            'revision-1',
            'session-1',
            'series-1',
            'compat-v1',
            'provenance-1',
            'rights-1',
        );
        $newer = new ObservationRevisionReference(
            'candle-2',
            'revision-2',
            'session-2',
            'series-1',
            'compat-v1',
            'provenance-2',
            'rights-1',
        );
        $context = new EvaluationContext(
            'instrument-1',
            'series-1',
            [$older, $newer],
            'EVT-001',
            'rule-v1',
            'NUM-BASIC-v1',
            'run-provenance',
            'rights-1',
        );

        expect($context->orderedObservations)->toBe([$older, $newer])
            ->and($context->ruleId)->toBe('EVT-001')
            ->and($context->numericPolicyVersion)->toBe('NUM-BASIC-v1')
            ->and(fn () => $context->orderedObservations[] = $older)->toThrow(Error::class)
            ->and(fn () => new EvaluationContext(
                'instrument-1',
                'series-1',
                [$older, 'invalid'],
                'EVT-001',
                'rule-v1',
                'NUM-BASIC-v1',
                'run-provenance',
                'rights-1',
            ))->toThrow(InvalidArgumentException::class);
    });

    it('preserves 21 caller-ordered references and multiple tied extrema as immutable evidence', function (): void {
        $references = [];
        for ($index = 0; $index < 20; $index++) {
            $references[] = new ObservationRevisionReference(
                'prior-observation-' . $index,
                'prior-revision-' . $index,
                'prior-session-' . $index,
                'series-daily',
                'compat-split-adjusted-v1',
                'source-provenance-' . $index,
                'synthetic-authority-v1',
            );
        }
        $references[] = new ObservationRevisionReference(
            'current-observation',
            'current-revision',
            'current-session',
            'series-daily',
            'compat-split-adjusted-v1',
            'current-source-provenance',
            'synthetic-authority-v1',
        );
        $context = new EvaluationContext(
            'instrument-synthetic-1',
            'series-daily',
            $references,
            'EVT-002',
            'rule-v1',
            'NUM-BASIC-v1',
            'run-provenance-v1',
            'synthetic-authority-v1',
        );
        $left = ExactDecimal::fromString('12345678901234567890.125');
        $right = new ExactRational('2469135780246913578025', '2');
        $comparison = new ComparisonEvidence(
            'current_close_vs_prior_high',
            $left,
            'synthetic_currency_units',
            ComparisonOperator::GREATER_THAN,
            $right,
            'synthetic_currency_units',
            false,
        );
        $tied = [$references[3], $references[8], $references[19]];
        $outcome = EvaluationOutcome::matched($context, [$comparison], $tied);
        $evidenceJson = json_encode([
            'observation_revisions' => array_map(
                static fn (ObservationRevisionReference $reference): string => $reference->revisionId,
                $context->orderedObservations,
            ),
            'left' => $comparison->leftOperand->value,
            'right' => [$right->numerator, $right->denominator],
            'unit' => $comparison->leftUnit,
            'tied' => array_map(
                static fn (ObservationRevisionReference $reference): string => $reference->revisionId,
                $outcome->tiedExtrema,
            ),
        ], JSON_THROW_ON_ERROR);

        expect(count($context->orderedObservations))->toBe(21)
            ->and($context->orderedObservations)->toBe($references)
            ->and($context->orderedObservations[0])->toBe($references[0])
            ->and($context->orderedObservations[19]->sessionId)->toBe('prior-session-19')
            ->and($context->orderedObservations[20]->sessionId)->toBe('current-session')
            ->and($outcome->tiedExtrema)->toBe($tied)
            ->and($comparison->leftOperand)->toBe($left)
            ->and($comparison->rightOperand)->toBe($right)
            ->and($comparison->leftUnit)->toBe('synthetic_currency_units')
            ->and($context->orderedObservations[3]->compatibilityReference)->toBe('compat-split-adjusted-v1')
            ->and($context->orderedObservations[3]->provenanceReference)->toBe('source-provenance-3')
            ->and($context->orderedObservations[3]->authorityReference)->toBe('synthetic-authority-v1')
            ->and(json_encode([
                'observation_revisions' => array_map(
                    static fn (ObservationRevisionReference $reference): string => $reference->revisionId,
                    $context->orderedObservations,
                ),
                'left' => $comparison->leftOperand->value,
                'right' => [$right->numerator, $right->denominator],
                'unit' => $comparison->leftUnit,
                'tied' => array_map(
                    static fn (ObservationRevisionReference $reference): string => $reference->revisionId,
                    $outcome->tiedExtrema,
                ),
            ], JSON_THROW_ON_ERROR))->toBe($evidenceJson)
            ->and(fn () => $context->orderedObservations[] = $references[0])->toThrow(Error::class);
    });

    it('represents matched, valid nonmatch, and unavailable as distinct outcomes', function (): void {
        $comparison = new ComparisonEvidence(
            'current_volume',
            ExactDecimal::fromString('200'),
            'synthetic_shares',
            ComparisonOperator::GREATER_THAN,
            ExactDecimal::fromString('200'),
            'synthetic_shares',
            false,
        );
        $reference = new ObservationRevisionReference(
            'candle-1',
            'revision-1',
            'session-1',
            'series-1',
            'compat-v1',
            'provenance-1',
            'rights-1',
        );
        $context = new EvaluationContext(
            'instrument-1',
            'series-1',
            [$reference],
            'EVT-001',
            'rule-v1',
            'NUM-BASIC-v1',
            'run-provenance',
            'rights-1',
        );
        $matched = EvaluationOutcome::matched($context, [$comparison], [$reference]);
        $notMatched = EvaluationOutcome::notMatched($context, [$comparison]);
        $unavailable = EvaluationOutcome::unavailable(UnavailableReasonCode::HISTORY_INSUFFICIENT);

        expect($matched->outcome)->toBe(MathematicalOutcome::MATCHED)
            ->and($notMatched->outcome)->toBe(MathematicalOutcome::NOT_MATCHED)
            ->and($unavailable->outcome)->toBe(MathematicalOutcome::UNAVAILABLE)
            ->and($unavailable->unavailableReason)->toBe(UnavailableReasonCode::HISTORY_INSUFFICIENT)
            ->and($notMatched->unavailableReason)->toBeNull()
            ->and($matched->tiedExtrema)->toBe([$reference])
            ->and($matched->context)->toBe($context)
            ->and($notMatched->context)->toBe($context)
            ->and($unavailable->context)->toBeNull()
            ->and($comparison->operator)->toBe(ComparisonOperator::GREATER_THAN);
    });
});
