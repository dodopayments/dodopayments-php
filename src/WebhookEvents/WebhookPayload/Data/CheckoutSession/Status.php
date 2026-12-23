<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession;

/**
 * The state of a checkout session for a webhook.
 */
enum Status: string
{
    case OPEN = 'open';

    case PAID = 'paid';

    case EXPIRED = 'expired';
}
