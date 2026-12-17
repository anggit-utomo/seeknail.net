<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

enum RetryFailure: string
{
    case TRANSIENT = 'transient';
    case RATE_LIMITED = 'rate_limited';
    case QUOTA_DEFERRED = 'quota_deferred';
    case PERMANENT = 'permanent';
    case ACCOUNTING_UNAVAILABLE = 'accounting_unavailable';
    case AMBIGUOUS_DISPATCH = 'ambiguous_dispatch';
}
