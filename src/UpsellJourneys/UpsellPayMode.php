<?php

declare(strict_types=1);

namespace Dodopayments\UpsellJourneys;

/**
 * How the customer pays for an offer.
 */
enum UpsellPayMode: string
{
    case ONE_CLICK = 'one_click';

    case WALLET = 'wallet';

    case FORM = 'form';
}
