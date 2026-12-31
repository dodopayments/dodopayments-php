<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

/**
 * The status of an upsell funnel. Only a live funnel shows offers.
 */
enum UpsellFunnelStatus: string
{
    case DRAFT = 'draft';

    case LIVE = 'live';

    case ARCHIVED = 'archived';
}
