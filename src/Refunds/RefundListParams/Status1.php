<?php

declare(strict_types=1);

namespace Dodopayments\Refunds\RefundListParams;

enum Status1: string
{
    case SUCCEEDED = 'succeeded';

    case FAILED = 'failed';

    case PENDING = 'pending';

    case REVIEW = 'review';
}
