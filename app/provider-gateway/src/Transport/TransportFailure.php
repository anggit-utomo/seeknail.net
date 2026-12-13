<?php

declare(strict_types=1);

namespace App\ProviderGateway\Transport;

enum TransportFailure: string
{
    case TIMEOUT = 'timeout';
    case CONNECTION = 'connection';
}
