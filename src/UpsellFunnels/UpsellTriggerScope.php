<?php

declare(strict_types=1);

namespace Dodopayments\UpsellFunnels;

/**
 * The kind of item that `ref_id` of a trigger names.
 */
enum UpsellTriggerScope: string
{
    case PRODUCT = 'product';

    case COLLECTION = 'collection';
}
