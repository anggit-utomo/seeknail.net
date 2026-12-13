<?php

declare(strict_types=1);

use App\MarketData\Persistence\CandleRepository;
use App\MarketData\Persistence\ObservationSeriesRepository;
use App\MarketData\Persistence\PgSqlCandleRepository;
use App\MarketData\Persistence\PgSqlObservationSeriesRepository;
use App\MarketData\Persistence\PgSqlQuoteSnapshotRepository;
use App\MarketData\Persistence\QuoteSnapshotRepository;

return [
    'bindings' => [
        CandleRepository::class => PgSqlCandleRepository::class,
        ObservationSeriesRepository::class => PgSqlObservationSeriesRepository::class,
        QuoteSnapshotRepository::class => PgSqlQuoteSnapshotRepository::class,
    ],
];
