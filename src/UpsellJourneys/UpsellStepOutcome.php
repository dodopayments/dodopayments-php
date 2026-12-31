<?php

declare(strict_types=1);

namespace Dodopayments\UpsellJourneys;

/**
 * The state of one offer in a journey.
 */
enum UpsellStepOutcome: string
{
    case SHOWN = 'shown';

    case SKIPPED = 'skipped';

    case PAYING = 'paying';

    case PROCESSING = 'processing';

    case ACCEPTED = 'accepted';

    case DECLINED = 'declined';

    case TIMED_OUT = 'timed_out';

    case FAILED = 'failed';
}
