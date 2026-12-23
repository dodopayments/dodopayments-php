<?php

declare(strict_types=1);

namespace Dodopayments\Webhooks\CheckoutSessionExpiredWebhookEvent\Data;

/**
 * The source of a checkout session.
 */
enum Origin: string
{
    case MERCHANT = 'merchant';

    case RECOVERY = 'recovery';

    case DUNNING = 'dunning';
}
