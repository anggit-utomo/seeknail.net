<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use Marko\Core\Attributes\Command;
use Marko\Core\Command\CommandInterface;
use Marko\Core\Command\Input;
use Marko\Core\Command\Output;
use Psr\Clock\ClockInterface;

#[Command(name: 'background-jobs:tick', description: 'Materialize bounded synthetic due work')]
final readonly class BackgroundJobsTickCommand implements CommandInterface
{
    public function __construct(
        private ScheduleOccurrenceService $occurrences,
        private SyntheticScheduleTargetProviderInterface $targets,
        private BackgroundJobsPolicy $policy,
        private ClockInterface $clock,
    ) {
    }

    public function execute(Input $input, Output $output): int
    {
        if (!$this->policy->enabled) {
            $output->writeLine('Synthetic background jobs are disabled.');
            return 0;
        }
        $count = $this->occurrences->materializeSyntheticCatchUp(
            'synthetic-bootstrap',
            'synthetic-v1',
            $this->clock->now(),
            $this->targets->targets(),
        );
        $output->writeLine('Materialized ' . $count . ' synthetic scheduled work item(s).');

        return 0;
    }
}
