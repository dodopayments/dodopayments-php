<?php

declare(strict_types=1);

namespace Dodopayments\Addons;

/**
 * The rule that calculates the line total of an add-on from its quantity.
 */
enum AddonPricingModel: string
{
    case FLAT = 'flat';

    case VOLUME = 'volume';

    case GRADUATED = 'graduated';
}
