<?php

declare(strict_types=1);

namespace App\ProviderGateway\Exception;

enum ProviderErrorKind: string
{
    case AUTHENTICATION = 'authentication';
    case AUTHORIZATION_OR_PLAN_LIMIT = 'authorization_or_plan_limit';
    case CONTRACT_VIOLATION = 'contract_violation';
    case INVALID_REQUEST = 'invalid_request';
    case MALFORMED_JSON = 'malformed_json';
    case NOT_FOUND = 'not_found';
    case RATE_LIMITED = 'rate_limited';
    case SERVER_ERROR = 'server_error';
    case TIMEOUT = 'timeout';
    case TRANSPORT_FAILURE = 'transport_failure';
    case UNEXPECTED_STATUS = 'unexpected_status';
}
