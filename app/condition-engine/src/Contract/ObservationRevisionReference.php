<?php

declare(strict_types=1);

namespace App\ConditionEngine\Contract;

use InvalidArgumentException;

final readonly class ObservationRevisionReference
{
    public function __construct(
        public string $observationId,
        public string $revisionId,
        public string $sessionId,
        public string $seriesId,
        public string $compatibilityReference,
        public string $provenanceReference,
        public string $authorityReference,
    ) {
        foreach ([
            $observationId,
            $revisionId,
            $sessionId,
            $seriesId,
            $compatibilityReference,
            $provenanceReference,
            $authorityReference,
        ] as $reference) {
            if ($reference === '') {
                throw new InvalidArgumentException('Observation references must not be empty.');
            }
        }
    }
}
