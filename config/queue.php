<?php

declare(strict_types=1);

use Marko\Config\Env;

return [
    'queue' => Env::string('QUEUE_NAME', 'default'),
    'retry_after' => Env::int('QUEUE_RETRY_AFTER', 90, min: 1),
    'max_attempts' => Env::int('QUEUE_MAX_ATTEMPTS', 3, min: 1),
];
