<?php

declare(strict_types=1);

namespace App\ProviderGateway\Transport;

interface ProviderTransport
{
    public function send(ProviderRequest $request): TransportResponse;
}
