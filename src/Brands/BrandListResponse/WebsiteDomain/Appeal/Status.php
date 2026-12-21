<?php

declare(strict_types=1);

namespace Dodopayments\Brands\BrandListResponse\WebsiteDomain\Appeal;

enum Status: string
{
    case PENDING = 'pending';

    case APPROVED = 'approved';

    case REJECTED = 'rejected';
}
