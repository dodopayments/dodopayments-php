<?php

declare(strict_types=1);

namespace Dodopayments\Disputes\DisputeListParams;

/**
 * The sort direction. The default is `desc`.
 */
enum SortOrder: string
{
    case ASC = 'asc';

    case DESC = 'desc';
}
