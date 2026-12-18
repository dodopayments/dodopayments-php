<?php

declare(strict_types=1);

namespace Dodopayments\Brands\BrandListResponse\WebsiteDomain;

/**
 * The review state of a website domain. The order matches the Postgres enum.
 */
enum Status: string
{
    case DRAFT = 'draft';

    case UNDER_REVIEW = 'under_review';

    case ON_HOLD = 'on_hold';

    case APPROVED = 'approved';

    case FAILED = 'failed';
}
