<?php

declare(strict_types=1);

namespace App\ProviderGateway\Transport;

use InvalidArgumentException;

final readonly class TransportResponse
{
    /**
     * @param array<string, string> $headers
     */
    public function __construct(
        public ?int $status,
        public array $headers,
        public string $body,
        public ?TransportFailure $failure = null,
    ) {
        if (($failure === null) !== ($status !== null)) {
            throw new InvalidArgumentException('Transport response must contain either an HTTP status or a transport failure.');
        }
        if ($status !== null && ($status < 100 || $status > 599)) {
            throw new InvalidArgumentException('Synthetic HTTP status is outside the valid status-code range.');
        }

        foreach ($headers as $name => $value) {
            if (!is_string($name) || !is_string($value)) {
                throw new InvalidArgumentException('Transport headers must be string pairs.');
            }
        }

        if ($failure !== null && ($headers !== [] || $body !== '')) {
            throw new InvalidArgumentException('Synthetic transport failures cannot carry HTTP response data.');
        }
    }

    public static function timeout(): self
    {
        return new self(null, [], '', TransportFailure::TIMEOUT);
    }

    public static function connectionFailure(): self
    {
        return new self(null, [], '', TransportFailure::CONNECTION);
    }
}
