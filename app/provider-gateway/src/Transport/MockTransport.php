<?php

declare(strict_types=1);

namespace App\ProviderGateway\Transport;

use RuntimeException;

/**
 * Deterministic FIFO transport for synthetic tests. It has no URL or network API.
 */
final class MockTransport implements ProviderTransport
{
    /** @var list<ProviderRequest> */
    private array $requests = [];

    /** @var list<TransportResponse> */
    private array $responses;

    /**
     * @param list<TransportResponse> $responses
     */
    public function __construct(array $responses)
    {
        foreach ($responses as $response) {
            if (!$response instanceof TransportResponse) {
                throw new \InvalidArgumentException('Mock transport fixtures must be TransportResponse values.');
            }
        }

        $this->responses = array_values($responses);
    }

    public function send(ProviderRequest $request): TransportResponse
    {
        $this->requests[] = $request;

        if ($this->responses === []) {
            throw new RuntimeException('Mock transport has no response fixture for this request.');
        }

        return array_shift($this->responses);
    }

    /**
     * @return list<ProviderRequest>
     */
    public function requests(): array
    {
        return $this->requests;
    }
}
