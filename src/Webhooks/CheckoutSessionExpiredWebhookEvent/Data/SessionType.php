<?php

declare(strict_types=1);

namespace Dodopayments\Webhooks\CheckoutSessionExpiredWebhookEvent\Data;

enum SessionType: string
{
    case ONE_TIME = 'one_time';

    case SUBSCRIPTION = 'subscription';
}
