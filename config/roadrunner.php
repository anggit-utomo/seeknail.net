<?php

declare(strict_types=1);

use Marko\Config\Env;

return [
    'max_request_size' => Env::int('ROADRUNNER_MAX_REQUEST_SIZE', 16, min: 1),
];
