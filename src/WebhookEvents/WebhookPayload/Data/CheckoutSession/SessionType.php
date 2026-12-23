<?php

declare(strict_types=1);

namespace Dodopayments\WebhookEvents\WebhookPayload\Data\CheckoutSession;

enum SessionType: string
{
    case ONE_TIME = 'one_time';

    case SUBSCRIPTION = 'subscription';
}
