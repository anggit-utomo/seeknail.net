<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

use Marko\Core\Attributes\Command;
use Marko\Core\Command\CommandInterface;
use Marko\Core\Command\Input;
use Marko\Core\Command\Output;

#[Command(name: 'background-jobs:relay', description: 'Reconcile and relay durable work to Marko queue')]
final readonly class BackgroundJobsRelayCommand implements CommandInterface
{
    public function __construct(
        private OutboxRelay $relay,
        private BackgroundJobsPolicy $policy,
    ) {
    }

    public function execute(Input $input, Output $output): int
    {
        if (!$this->policy->enabled) {
            $output->writeLine('Synthetic background jobs are disabled.');
            return 0;
        }
        $expired = $this->relay->reconcileExpiredWork();
        $recreated = $this->relay->recreateMissingTransportRows();
        $relayed = $this->relay->relayDue();
        $output->writeLine(
            "Reconciled $expired expired work intent(s); recreated $recreated missing transport row(s); "
            . "relayed $relayed outbox record(s).",
        );

        return 0;
    }
}
