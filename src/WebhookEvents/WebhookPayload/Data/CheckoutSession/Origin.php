<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession;

/**
 * The source of a checkout session.
 */
enum Origin: string
{
    case MERCHANT = 'merchant';

    case RECOVERY = 'recovery';

    case DUNNING = 'dunning';
}
