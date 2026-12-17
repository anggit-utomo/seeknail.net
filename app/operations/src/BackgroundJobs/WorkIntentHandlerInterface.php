<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

interface WorkIntentHandlerInterface
{
    /**
     * Implementations must revalidate current authority before protected effects and must not
     * retain the claim or actor context beyond this invocation.
     */
    public function handle(WorkClaim $claim, array $intent): WorkExecutionResult;
}
