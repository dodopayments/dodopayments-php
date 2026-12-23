<?php

declare(strict_types=1);

namespace Dodopayments\Webhooks\CheckoutSessionExpiredWebhookEvent\Data;

/**
 * The state of a checkout session for a webhook.
 */
enum Status: string
{
    case OPEN = 'open';

    case PAID = 'paid';

    case EXPIRED = 'expired';
}
