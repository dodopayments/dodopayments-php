<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions\SubscriptionListParams;

/**
 * The direction of the sort. The default is `desc`.
 */
enum SortOrder: string
{
    case ASC = 'asc';

    case DESC = 'desc';
}
