<?php

declare(strict_types=1);

namespace Dodopayments\AuditLogs\AuditEntry;

/**
 * The log that holds an Audit Entry.
 */
enum Log: string
{
    case SECURITY = 'security';

    case AUDIT = 'audit';
}
