<?php

declare(strict_types=1);

namespace App\ConditionEngine\Contract;

use App\ConditionEngine\Value\ExactDecimal;
use App\ConditionEngine\Value\ExactRational;
use InvalidArgumentException;

final readonly class ComparisonEvidence
{
    public function __construct(
        public string $measurementName,
        public ExactDecimal|ExactRational $leftOperand,
        public string $leftUnit,
        public ComparisonOperator $operator,
        public ExactDecimal|ExactRational $rightOperand,
        public string $rightUnit,
        public bool $result,
    ) {
        if ($measurementName === '' || $leftUnit === '' || $rightUnit === '') {
            throw new InvalidArgumentException('Comparison evidence requires measurement names and units.');
        }
    }
}
