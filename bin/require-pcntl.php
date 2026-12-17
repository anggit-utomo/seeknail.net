<?php

declare(strict_types=1);

$requiredFunctions = [
    'pcntl_async_signals',
    'pcntl_signal',
    'pcntl_alarm',
];

if (!extension_loaded('pcntl')) {
    fwrite(STDERR, "Worker startup refused: required PHP extension ext-pcntl is not loaded.\n");
    exit(78);
}

foreach ($requiredFunctions as $function) {
    if (!function_exists($function)) {
        fwrite(STDERR, "Worker startup refused: required PCNTL function {$function} is unavailable.\n");
        exit(78);
    }
}
