<?php

declare(strict_types=1);

namespace Dodopayments\SecurityHistory\SecurityHistoryListParams;

/**
 * The type of the Actor of an Audit Entry.
 */
enum ActorType: string
{
    case MERCHANT_USER = 'merchant_user';

    case API_KEY = 'api_key';

    case OAUTH_CLIENT = 'oauth_client';

    case CUSTOMER = 'customer';

    case DODO_TEAM = 'dodo_team';

    case SYSTEM = 'system';

    case CONNECTED_ACCOUNT = 'connected_account';
}
