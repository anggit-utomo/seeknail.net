<?php

declare(strict_types=1);

namespace App\ConditionEngine\Contract;

use InvalidArgumentException;

/**
 * Mathematical result only; pending and failed work belong to orchestration.
 *
 * @param list<ComparisonEvidence> $comparisons
 * @param list<ObservationRevisionReference> $tiedExtrema
 */
final readonly class EvaluationOutcome
{
    /**
     * @param list<ComparisonEvidence> $comparisons
     * @param list<ObservationRevisionReference> $tiedExtrema
     */
    private function __construct(
        public ?EvaluationContext $context,
        public MathematicalOutcome $outcome,
        public ?UnavailableReasonCode $unavailableReason,
        public array $comparisons,
        public array $tiedExtrema,
    ) {
        if (($outcome === MathematicalOutcome::UNAVAILABLE) !== ($unavailableReason !== null)) {
            throw new InvalidArgumentException('Only unavailable outcomes carry an unavailable reason.');
        }
        foreach ($comparisons as $comparison) {
            if (!$comparison instanceof ComparisonEvidence) {
                throw new InvalidArgumentException('Outcome comparisons must be typed evidence.');
            }
        }
        foreach ($tiedExtrema as $observation) {
            if (!$observation instanceof ObservationRevisionReference) {
                throw new InvalidArgumentException('Tied extrema must be ordered revision references.');
            }
        }
    }

    /**
     * @param list<ComparisonEvidence> $comparisons
     * @param list<ObservationRevisionReference> $tiedExtrema
     */
    public static function matched(
        EvaluationContext $context,
        array $comparisons = [],
        array $tiedExtrema = [],
    ): self
    {
        return new self($context, MathematicalOutcome::MATCHED, null, $comparisons, $tiedExtrema);
    }

    /**
     * @param list<ComparisonEvidence> $comparisons
     * @param list<ObservationRevisionReference> $tiedExtrema
     */
    public static function notMatched(
        EvaluationContext $context,
        array $comparisons = [],
        array $tiedExtrema = [],
    ): self
    {
        return new self($context, MathematicalOutcome::NOT_MATCHED, null, $comparisons, $tiedExtrema);
    }

    /**
     * @param list<ComparisonEvidence> $comparisons
     * @param list<ObservationRevisionReference> $tiedExtrema
     */
    public static function unavailable(
        UnavailableReasonCode $reason,
        array $comparisons = [],
        array $tiedExtrema = [],
        ?EvaluationContext $context = null,
    ): self {
        return new self($context, MathematicalOutcome::UNAVAILABLE, $reason, $comparisons, $tiedExtrema);
    }
}
