<?php

declare(strict_types=1);

namespace Dodopayments\SecurityHistory\SecurityHistoryListParams;

/**
 * Only the entries of this mode. With no value, the result has the entries of the two modes.
 */
enum Mode: string
{
    case LIVE = 'live';

    case TEST = 'test';
}
