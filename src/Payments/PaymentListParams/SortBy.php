<?php

declare(strict_types=1);

namespace Dodopayments\Payments\PaymentListParams;

/**
 * The field that sets the order of the list. The default is `created_at`.
 * With no `currency` filter, `amount` compares the stored USD equivalent of each payment,
 * at the exchange rate on the payment date. Thus two payments in one currency can be in a
 * different order than their `total_amount`, because the rates on their dates are different.
 * For some adaptive pricing payments, the stored value does not include the adaptive pricing
 * fee.
 * With a `currency` filter, `amount` compares `total_amount`.
 * Payments with the same value are in `created_at` order, then in `payment_id` order. These
 * orders also follow `sort_order`.
 */
enum SortBy: string
{
    case CREATED_AT = 'created_at';

    case AMOUNT = 'amount';
}
