<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

/**
 * `purchase` sells one more product. `upgrade` replaces the subscription of the first payment.
 */
enum UpsellOfferKind: string
{
    case PURCHASE = 'purchase';

    case UPGRADE = 'upgrade';
}
