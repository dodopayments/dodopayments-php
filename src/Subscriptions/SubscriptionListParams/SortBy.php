<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions\SubscriptionListParams;

/**
 * The field that sets the order of the list. The default is `created_at`.
 * `amount` compares `recurring_pre_tax_amount`, and it needs a `currency` filter.
 * Subscriptions with the same value are in `created_at` order, then in
 * `subscription_id` order. These orders also follow `sort_order`.
 */
enum SortBy: string
{
    case CREATED_AT = 'created_at';

    case NEXT_BILLING_DATE = 'next_billing_date';

    case AMOUNT = 'amount';
}
