<?php

declare(strict_types=1);

namespace Dodopayments\Refunds\RefundListParams;

/**
 * The field that sets the order of the list. The default is `created_at`.
 * `amount` needs a `currency` filter. Refunds with the same value are in `created_at`
 * order, then in `refund_id` order. These orders also follow `sort_order`.
 */
enum SortBy: string
{
    case CREATED_AT = 'created_at';

    case AMOUNT = 'amount';
}
