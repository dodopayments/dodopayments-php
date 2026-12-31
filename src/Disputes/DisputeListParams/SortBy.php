<?php

declare(strict_types=1);

namespace Dodopayments\Disputes\DisputeListParams;

/**
 * The column that sets the order. The default is `created_at`. With `respond_by`, open
 * disputes are first, then the deadline in the direction of `sort_order`. To show the nearest
 * deadline first, send `sort_order=asc`.
 */
enum SortBy: string
{
    case CREATED_AT = 'created_at';

    case RESPOND_BY = 'respond_by';
}
