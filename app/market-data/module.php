<?php

declare(strict_types=1);

use App\MarketData\Persistence\CandleRepository;
use App\MarketData\Persistence\ObservationSeriesRepository;
use App\MarketData\Persistence\PgSqlCandleRepository;
use App\MarketData\Persistence\PgSqlObservationSeriesRepository;
use App\MarketData\Persistence\PgSqlQuoteSnapshotRepository;
use App\MarketData\Persistence\QuoteSnapshotRepository;
use App\MarketData\Ingestion\CandleIngestionService;
use App\MarketData\Ingestion\DurableIngestionState;
use App\MarketData\Ingestion\IngestionScopeAuthority;
use App\MarketData\Ingestion\CorrectionHoldReleaseAuthorizerInterface;
use App\MarketData\Ingestion\RejectingCorrectionHoldReleaseAuthorizer;
use App\MarketData\Ingestion\QuarantineResolutionAuthorizerInterface;
use App\MarketData\Ingestion\RejectingQuarantineResolutionAuthorizer;
use App\MarketData\Quality\CandleQualityValidator;

return [
    'bindings' => [
        CandleIngestionService::class => CandleIngestionService::class,
        DurableIngestionState::class => DurableIngestionState::class,
        IngestionScopeAuthority::class => IngestionScopeAuthority::class,
        CorrectionHoldReleaseAuthorizerInterface::class => RejectingCorrectionHoldReleaseAuthorizer::class,
        QuarantineResolutionAuthorizerInterface::class => RejectingQuarantineResolutionAuthorizer::class,
        CandleQualityValidator::class => CandleQualityValidator::class,
        CandleRepository::class => PgSqlCandleRepository::class,
        ObservationSeriesRepository::class => PgSqlObservationSeriesRepository::class,
        QuoteSnapshotRepository::class => PgSqlQuoteSnapshotRepository::class,
    ],
];
