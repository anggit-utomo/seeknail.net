<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

/**
 * Safe default until an explicitly reviewed synthetic handler is registered.
 */
final class RejectingWorkIntentHandler implements WorkIntentHandlerInterface
{
    public function handle(WorkClaim $claim, array $intent): WorkExecutionResult
    {
        return WorkExecutionResult::failed('NO_AUTHORIZED_HANDLER_REGISTERED');
    }
}
