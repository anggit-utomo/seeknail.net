<?php

declare(strict_types=1);

namespace App\ProviderGateway\Json;

final readonly class JsonMember
{
    public function __construct(
        public string $name,
        public mixed $value,
    ) {
    }
}
