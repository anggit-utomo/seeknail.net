<?php

declare(strict_types=1);

namespace App\ConditionEngine\Contract;

use InvalidArgumentException;

/**
 * Caller-supplied identity and ordered revision references; this value does not resolve or validate a window.
 */
final readonly class EvaluationContext
{
    /**
     * @param list<ObservationRevisionReference> $orderedObservations
     */
    public function __construct(
        public string $instrumentId,
        public string $seriesId,
        public array $orderedObservations,
        public string $ruleId,
        public string $ruleVersion,
        public string $numericPolicyVersion,
        public string $provenanceReference,
        public string $authorityReference,
    ) {
        foreach ([
            $instrumentId,
            $seriesId,
            $ruleId,
            $ruleVersion,
            $numericPolicyVersion,
            $provenanceReference,
            $authorityReference,
        ] as $reference) {
            if ($reference === '') {
                throw new InvalidArgumentException('Evaluation context references must not be empty.');
            }
        }

        foreach ($orderedObservations as $observation) {
            if (!$observation instanceof ObservationRevisionReference) {
                throw new InvalidArgumentException('Ordered observations must be immutable revision references.');
            }
        }
    }
}
