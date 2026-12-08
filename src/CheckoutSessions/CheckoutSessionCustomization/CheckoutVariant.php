<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions\CheckoutSessionCustomization;

/**
 * Which checkout the buyer sees. `express` always uses the single-page checkout,
 * whatever the value of `feature_flags.single_page`.
 *
 * Default is `standard`
 */
enum CheckoutVariant: string
{
    case STANDARD = 'standard';

    case EXPRESS = 'express';
}
