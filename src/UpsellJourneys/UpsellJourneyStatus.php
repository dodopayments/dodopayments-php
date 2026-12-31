<?php

declare(strict_types=1);

namespace Dodopayments\UpsellJourneys;

/**
 * The state of an upsell journey.
 */
enum UpsellJourneyStatus: string
{
    case ACTIVE = 'active';

    case COMPLETED = 'completed';

    case EXPIRED = 'expired';
}
