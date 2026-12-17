<?php

declare(strict_types=1);

namespace App\Operations\BackgroundJobs;

enum RetryDisposition: string
{
    case DEFER = 'defer';
    case FAILED = 'failed';
    case BLOCKED = 'blocked';
    case RECONCILE = 'reconcile';
}
