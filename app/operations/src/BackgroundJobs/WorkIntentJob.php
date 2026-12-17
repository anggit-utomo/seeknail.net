<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use Marko\Core\Container\ContainerInterface;
use Marko\Queue\ContainerAwareJobInterface;
use Marko\Queue\Job;
use Marko\Queue\JobEnvelope;

final class WorkIntentJob extends Job implements ContainerAwareJobInterface
{
    private ?ContainerInterface $container = null;
    private ?JobEnvelope $jobEnvelope = null;

    public function __construct(
        public readonly string $workId,
        public readonly int $generation,
    ) {
        // A transport failure is recovered from PostgreSQL work_intents/outbox, not
        // by multiplying the application retry budget inside the queue driver.
        $this->maxAttempts = 1;
        $this->backoff = 5;
        $this->timeout = 45;
    }

    public function handle(): void
    {
        $this->container()
            ->get(WorkIntentConsumerInterface::class)
            ->consume($this->workId, $this->generation);
    }

    public function setContainer(ContainerInterface $container): void
    {
        $this->container = $container;
    }

    public function setJobEnvelope(JobEnvelope $jobEnvelope): void
    {
        $this->jobEnvelope = $jobEnvelope;
    }

    public function releaseContainer(): void
    {
        $this->container = null;
        $this->jobEnvelope = null;
    }

    private function container(): ContainerInterface
    {
        return $this->container ?? throw new \LogicException('Marko container was not injected into the job.');
    }
}
