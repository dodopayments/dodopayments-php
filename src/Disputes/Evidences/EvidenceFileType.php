<?php

declare(strict_types=1);

namespace Dodopayments\Disputes\Evidences;

/**
 * The type of an evidence file.
 */
enum EvidenceFileType: string
{
    case RECEIPT = 'receipt';

    case CUSTOMER_COMMUNICATION = 'customer_communication';

    case SHIPPING_DOCUMENTATION = 'shipping_documentation';

    case SERVICE_DOCUMENTATION = 'service_documentation';

    case REFUND_POLICY = 'refund_policy';

    case CANCELLATION_POLICY = 'cancellation_policy';

    case TERMS_OF_SERVICE = 'terms_of_service';

    case ACCESS_ACTIVITY_LOG = 'access_activity_log';

    case OTHER = 'other';
}
