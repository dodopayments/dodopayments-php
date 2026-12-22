<?php

declare(strict_types=1);

namespace Dodopayments\Webhooks\CheckoutSessionCreatedWebhookEvent\Data;

enum SessionType: string
{
    case ONE_TIME = 'one_time';

    case SUBSCRIPTION = 'subscription';
}
