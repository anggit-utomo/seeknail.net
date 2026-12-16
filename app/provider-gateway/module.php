<?php

declare(strict_types=1);

use App\ProviderGateway\QuotaManagement\QuotaAdmissionService;
use App\ProviderGateway\QuotaManagement\QuotaClock;
use App\ProviderGateway\QuotaManagement\QuotaResolutionAuthorizer;
use App\ProviderGateway\QuotaManagement\RejectingQuotaResolutionAuthorizer;
use App\ProviderGateway\QuotaManagement\SystemQuotaClock;

return [
    'bindings' => [
        QuotaAdmissionService::class => QuotaAdmissionService::class,
        QuotaClock::class => SystemQuotaClock::class,
        QuotaResolutionAuthorizer::class => RejectingQuotaResolutionAuthorizer::class,
    ],
];
