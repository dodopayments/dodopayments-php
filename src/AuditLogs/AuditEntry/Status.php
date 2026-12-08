<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs\AuditEntry;

/**
 * The status that a read shows. The table stores `interrupted` as `pending`.
 */
enum Status: string
{
    case PENDING = 'pending';

    case SUCCEEDED = 'succeeded';

    case FAILED = 'failed';

    case INTERRUPTED = 'interrupted';
}
