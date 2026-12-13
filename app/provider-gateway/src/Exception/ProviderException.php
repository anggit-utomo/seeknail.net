<?php

declare(strict_types=1);

namespace App\ProviderGateway\Exception;

use App\ProviderGateway\Quota\QuotaMetadata;
use RuntimeException;
use Throwable;

final class ProviderException extends RuntimeException
{
    public function __construct(
        public readonly ProviderErrorKind $kind,
        public readonly ?int $httpStatus,
        public readonly QuotaMetadata $quota,
        ?Throwable $previous = null,
    ) {
        parent::__construct('Provider operation failed: ' . $kind->value, previous: $previous);
    }
}
