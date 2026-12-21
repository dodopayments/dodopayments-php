<?php

declare(strict_types=1);

namespace Dodopayments\Customers\CustomerListParams;

/**
 * The field that sets the order of the list. The default is `created_at`. Customers with
 * the same value are in `created_at` order, then in `customer_id` order. These orders also
 * follow `sort_order`.
 */
enum SortBy: string
{
    case CREATED_AT = 'created_at';

    case NAME = 'name';
}
