<?php

declare(strict_types=1);

namespace Dodopayments\CheckoutSessions\DiscountCoverage;

/**
 * Whether a code covers all the lines of its scope.
 */
enum Covers: string
{
    case ALL = 'all';

    case SOME = 'some';
}
