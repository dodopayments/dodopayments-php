<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions\CheckoutSessionCustomization;

/**
 * How the Google Pay button looks in a single-page checkout. `logo_only` hides the saved
 * cards that Google can show on the button. It does not change the payment.
 *
 * Default is `standard`
 */
enum GooglePayButtonStyle: string
{
    case STANDARD = 'standard';

    case LOGO_ONLY = 'logo_only';
}
