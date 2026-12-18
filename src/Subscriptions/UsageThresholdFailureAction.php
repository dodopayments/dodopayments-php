<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions;

/**
 * The subscription status after a failed threshold payment. Both values use the
 * current retries and dunning.
 */
enum UsageThresholdFailureAction: string
{
    case HOLD = 'hold';

    case CONTINUE = 'continue';
}
