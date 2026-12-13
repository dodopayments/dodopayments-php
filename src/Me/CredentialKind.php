<?php

declare(strict_types=1);

namespace Dodopayments\Me;

/**
 * The kind of credential that a bearer token is.
 */
enum CredentialKind: string
{
    case API_KEY = 'api_key';

    case OAUTH = 'oauth';

    case WORKLOAD = 'workload';
}
