<?php

declare(strict_types=1);

namespace Dodopayments\Refunds\RefundListParams;

/**
 * The direction of the sort. The default is `desc`.
 */
enum SortOrder: string
{
    case ASC = 'asc';

    case DESC = 'desc';
}
