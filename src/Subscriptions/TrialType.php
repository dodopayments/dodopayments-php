<?php

declare(strict_types=1);

namespace Dodopayments\Subscriptions;

/**
 * The type of a trial: no trial, a free trial or a paid trial.
 */
enum TrialType: string
{
    case NONE = 'none';

    case FREE = 'free';

    case PAID = 'paid';
}
