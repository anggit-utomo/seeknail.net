<?php

declare(strict_types=1);

namespace App\ConditionEngine\Contract;

/**
 * Reuses approved quality reason codes; engine-specific cases remain proposed for registry review.
 */
enum UnavailableReasonCode: string
{
    case FINALITY_UNKNOWN = 'FINALITY_UNKNOWN';
    case HISTORY_INSUFFICIENT = 'HISTORY_INSUFFICIENT';
    case BASIS_INCOMPATIBLE = 'BASIS_INCOMPATIBLE';
    case ANOMALY_UNRESOLVED = 'ANOMALY_UNRESOLVED';
    case EVIDENCE_INCONSISTENT = 'EVIDENCE_INCONSISTENT';
    case RULE_VERSION_UNAVAILABLE = 'RULE_VERSION_UNAVAILABLE';
    case BASIC_ARITHMETIC_UNDEFINED = 'BASIC_ARITHMETIC_UNDEFINED';
    case INPUT_REVISION_SUPERSEDED = 'INPUT_REVISION_SUPERSEDED';
}
