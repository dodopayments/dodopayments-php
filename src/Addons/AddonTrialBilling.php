<?php

declare(strict_types=1);

namespace Dodopayments\Addons;

/**
 * When an add-on bills while its subscription is in a trial. Outside a trial, both settings bill
 * as a normal add-on.
 */
enum AddonTrialBilling: string
{
    case AT_TRIAL_END = 'at_trial_end';

    case UPFRONT = 'upfront';
}
