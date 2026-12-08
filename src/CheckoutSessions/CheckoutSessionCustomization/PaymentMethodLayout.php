<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions\CheckoutSessionCustomization;

/**
 * How a single-page checkout shows the payment methods. Set it only with
 * `feature_flags.single_page: true`. Otherwise, Dodo Payments can ignore it or
 * refuse the request.
 *
 * If you do not set it, Dodo Payments selects the layout.
 */
enum PaymentMethodLayout: string
{
    case ACCORDION = 'accordion';

    case TABS = 'tabs';
}
