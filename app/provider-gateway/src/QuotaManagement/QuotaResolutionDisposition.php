<?php

declare(strict_types=1);

namespace App\ProviderGateway\QuotaManagement;

enum QuotaResolutionDisposition: string
{
    case CONFIRMED_CHARGE = 'confirmed_charge';
    case PROVEN_NO_CHARGE = 'proven_no_charge';
}
