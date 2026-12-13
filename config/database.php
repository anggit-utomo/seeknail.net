<?php

declare(strict_types=1);

use Marko\Config\Env;

return [
    'driver' => 'pgsql',
    'host' => Env::string('DB_HOST', '127.0.0.1'),
    'port' => Env::int('DB_PORT', 5432, min: 1, max: 65535),
    'database' => Env::string('DB_DATABASE', 'seeknail_local'),
    'username' => Env::string('DB_USERNAME', 'seeknail'),
    'password' => Env::string('DB_PASSWORD', ''),
];
