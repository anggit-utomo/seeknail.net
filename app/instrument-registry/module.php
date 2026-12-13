<?php

declare(strict_types=1);

use App\InstrumentRegistry\Persistence\InstrumentMappingRepository;
use App\InstrumentRegistry\Persistence\CalendarRepository;
use App\InstrumentRegistry\Persistence\InstrumentRepository;
use App\InstrumentRegistry\Persistence\PgSqlCalendarRepository;
use App\InstrumentRegistry\Persistence\PgSqlInstrumentRepository;
use App\InstrumentRegistry\Persistence\PgSqlInstrumentMappingRepository;
use App\InstrumentRegistry\Persistence\PgSqlProvenanceRepository;
use App\InstrumentRegistry\Persistence\PgSqlRightsPolicyRepository;
use App\InstrumentRegistry\Persistence\PgSqlUniverseRepository;
use App\InstrumentRegistry\Persistence\ProvenanceRepository;
use App\InstrumentRegistry\Persistence\RightsPolicyRepository;
use App\InstrumentRegistry\Persistence\UniverseRepository;

return [
    'bindings' => [
        CalendarRepository::class => PgSqlCalendarRepository::class,
        InstrumentRepository::class => PgSqlInstrumentRepository::class,
        InstrumentMappingRepository::class => PgSqlInstrumentMappingRepository::class,
        ProvenanceRepository::class => PgSqlProvenanceRepository::class,
        RightsPolicyRepository::class => PgSqlRightsPolicyRepository::class,
        UniverseRepository::class => PgSqlUniverseRepository::class,
    ],
];
