<?php

declare(strict_types=1);

namespace Dodopayments\Payments\PaymentListParams;

/**
 * The direction of the sort. The default is `desc`.
 */
enum SortOrder: string
{
    case ASC = 'asc';

    case DESC = 'desc';
}
