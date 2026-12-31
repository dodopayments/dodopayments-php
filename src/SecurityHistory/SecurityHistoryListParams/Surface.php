<?php

declare(strict_types=1);

namespace Dodopayments\SecurityHistory\SecurityHistoryListParams;

/**
 * The Surface of an Audit Entry.
 */
enum Surface: string
{
    case DASHBOARD = 'dashboard';

    case API = 'api';

    case MCP = 'mcp';

    case SENTRA = 'sentra';

    case CUSTOMER_PORTAL = 'customer_portal';

    case DODO_INTERNAL = 'dodo_internal';

    case SYSTEM = 'system';

    case CONNECTED_ACCOUNT_PORTAL = 'connected_account_portal';
}
