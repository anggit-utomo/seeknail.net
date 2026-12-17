<?php

declare(strict_types=1);

namespace Tests\SupervisedShutdown;

use DateTimeImmutable;
use Psr\Clock\ClockInterface;

final readonly class FixedApplicationClock implements ClockInterface
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable('2037-03-22T12:00:00Z');
    }
}
